<?php

namespace Tests\Feature\Auth;

use App\Models\Passport\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Auth\LoginThrottle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-41: /auth/login is rate limited per client IP and username, so the public
 * dashboard client cannot be used to guess passwords quickly.
 */
class LoginRateLimitTest extends TestCase
{
    use DatabaseTransactions;

    private Client $client;

    private Client $web;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = Client::factory()->password()->create(['secret' => null, 'allowed_scopes' => ['dashboard']]);
        $this->web = Client::factory()->password()->create(['secret' => null]);
        Client::factory()->personalAccess()->create();
        User::factory()->create(['username' => 'limituser', 'password' => bcrypt('password')])
            ->roles()->attach(Role::firstOrCreate(['name' => 'admin']));
    }

    private function loginAttempt(string $username, string $password)
    {
        return $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => $username,
            'password' => $password,
            'client_id' => $this->client->id,
            'scope' => ['dashboard'],
        ]);
    }

    #[Test]
    public function repeated_attempts_for_one_username_are_throttled()
    {
        for ($i = 0; $i < 10; $i++) {
            $this->loginAttempt('limituser', 'wrong-password')->assertStatus(401);
        }

        $this->loginAttempt('limituser', 'password')->assertStatus(429);
    }

    #[Test]
    public function throttling_one_username_does_not_block_another()
    {
        for ($i = 0; $i < 10; $i++) {
            $this->loginAttempt('limituser', 'wrong-password');
        }

        $this->loginAttempt('someone-else', 'wrong-password')->assertStatus(401);
    }

    private function oauthAttempt(string $username, string $password)
    {
        return $this->postJson('/oauth/token', [
            'grant_type' => 'password',
            'username' => $username,
            'password' => $password,
            'client_id' => $this->web->id,
            'scope' => 'me',
        ]);
    }

    #[Test]
    public function the_token_endpoint_counts_against_the_same_limit_as_login()
    {
        for ($i = 0; $i < 10; $i++) {
            $this->loginAttempt('limituser', 'wrong-password')->assertStatus(401);
        }

        $this->oauthAttempt('limituser', 'password')->assertStatus(429);
    }

    #[Test]
    public function login_counts_against_the_same_limit_as_the_token_endpoint()
    {
        for ($i = 0; $i < 10; $i++) {
            $this->oauthAttempt('limituser', 'wrong-password')->assertStatus(401);
        }

        $this->loginAttempt('limituser', 'password')->assertStatus(429);
    }

    #[Test]
    public function spellings_of_one_account_share_one_limit()
    {
        for ($i = 0; $i < 4; $i++) {
            $this->loginAttempt('limituser', 'wrong-password');
            $this->loginAttempt('LIMITUSER', 'wrong-password');
            $this->oauthAttempt('Limituser', 'wrong-password');
        }

        $this->loginAttempt('limituser', 'wrong-password')->assertStatus(429);
        $this->oauthAttempt('LimitUser', 'wrong-password')->assertStatus(429);
    }

    #[Test]
    public function the_account_limit_applies_across_ip_addresses()
    {
        // Each IP stays under its own limit, so only the per-account limit can stop these.
        for ($i = 0; $i < 20; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.'.($i % 10 + 1)])
                ->loginAttempt('limituser', 'wrong-password')
                ->assertStatus(401);
        }

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
            ->loginAttempt('limituser', 'password')
            ->assertStatus(429);
    }

    #[Test]
    public function an_unknown_account_is_throttled_and_answered_like_an_existing_one()
    {
        $existing = $this->loginAttempt('limituser', 'wrong-password');
        $unknown = $this->loginAttempt('nobody-here', 'wrong-password');

        $existing->assertStatus(401);
        $unknown->assertStatus(401);
        $this->assertSame($existing->json(), $unknown->json());

        for ($i = 0; $i < 9; $i++) {
            $this->loginAttempt('nobody-here', 'wrong-password');
        }
        $this->loginAttempt('nobody-here', 'wrong-password')->assertStatus(429);
    }

    #[Test]
    public function refresh_token_requests_are_not_throttled()
    {
        for ($i = 0; $i < 10; $i++) {
            $this->oauthAttempt('limituser', 'wrong-password');
        }

        $response = $this->postJson('/oauth/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => 'not-a-real-refresh-token',
            'client_id' => $this->web->id,
        ]);

        $this->assertNotSame(429, $response->getStatusCode());
    }

    private function rawOAuth(string $contentType, array $fields)
    {
        $server = ['CONTENT_TYPE' => $contentType, 'HTTP_ACCEPT' => 'application/json'];

        if (str_contains($contentType, 'form-urlencoded')) {
            return $this->call('POST', '/oauth/token', $fields, [], [], $server, '');
        }

        return $this->call('POST', '/oauth/token', [], [], [], $server, json_encode($fields));
    }

    /** Body types and whether the token endpoint reads the password from them (400 when it does not). */
    public static function bodyTypes(): array
    {
        return [
            'json' => ['application/json', 401],
            'json with charset' => ['application/json; charset=utf-8', 401],
            'x-json' => ['application/x-json', 401],
            'form' => ['application/x-www-form-urlencoded', 401],
            'vendor json' => ['application/vnd.api+json', 401],
            'plain text' => ['text/plain', 400],
        ];
    }

    #[Test]
    #[DataProvider('bodyTypes')]
    public function password_attempts_are_counted_whatever_the_body_type(string $contentType, int $refusedAs)
    {
        for ($i = 0; $i < 10; $i++) {
            $this->rawOAuth($contentType, [
                'grant_type' => 'password', 'username' => 'limituser', 'password' => 'wrong-password',
                'client_id' => $this->web->id, 'scope' => 'me',
            ])->assertStatus($refusedAs);
        }

        if ($refusedAs === 401) {
            // The password was checked each time, so each failure counts.
            $this->oauthAttempt('limituser', 'password')->assertStatus(429);
        } else {
            // The password was never read, so nothing was checked or counted.
            $this->oauthAttempt('limituser', 'password')->assertOk();
        }
    }

    #[Test]
    public function the_counted_account_is_the_one_whose_password_is_checked()
    {
        // The query string names another account; the grant checks the body's username.
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/oauth/token?username=nobody-here', [
                'grant_type' => 'password', 'username' => 'limituser', 'password' => 'wrong-password',
                'client_id' => $this->web->id, 'scope' => 'me',
            ])->assertStatus(401);
        }

        $this->postJson('/oauth/token?username=nobody-here', [
            'grant_type' => 'password', 'username' => 'limituser', 'password' => 'password',
            'client_id' => $this->web->id, 'scope' => 'me',
        ])->assertStatus(429);
    }

    #[Test]
    public function successful_sign_ins_are_not_counted()
    {
        for ($i = 0; $i < 25; $i++) {
            $this->oauthAttempt('limituser', 'password')->assertOk();
        }

        $this->loginAttempt('limituser', 'password')->assertOk();
    }

    #[Test]
    public function a_request_with_a_bad_client_is_not_counted()
    {
        $confidential = Client::factory()->password()->create(['secret' => 'confidential-secret-for-test']);

        for ($i = 0; $i < 15; $i++) {
            $this->postJson('/oauth/token', [
                'grant_type' => 'password', 'username' => 'limituser', 'password' => 'password',
                'client_id' => $confidential->id, 'client_secret' => 'wrong-secret', 'scope' => 'me',
            ])->assertStatus(400);
        }

        $this->oauthAttempt('limituser', 'password')->assertOk();
    }

    private function reservedFrom(string $ip)
    {
        $request = Request::create('/auth/login', 'POST', ['username' => 'limituser']);
        $request->server->set('REMOTE_ADDR', $ip);

        return LoginThrottle::start($request, 'limituser');
    }

    #[Test]
    public function attempts_still_in_flight_count_against_the_limit()
    {
        // Ten attempts from one IP that have started but not finished (no password result yet).
        for ($i = 0; $i < 10; $i++) {
            $this->reservedFrom('198.51.100.1');
        }

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.1'])
            ->loginAttempt('limituser', 'password')
            ->assertStatus(429);
    }

    #[Test]
    public function in_flight_attempts_from_many_ips_count_against_the_account_limit()
    {
        for ($i = 0; $i < 20; $i++) {
            $this->reservedFrom('198.51.100.'.($i % 10 + 1));
        }

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
            ->loginAttempt('limituser', 'password')
            ->assertStatus(429);
    }

    #[Test]
    public function refused_attempts_do_not_extend_the_lock()
    {
        $account = LoginThrottle::accountKey('limituser');
        for ($i = 0; $i < 10; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.7'])
                ->loginAttempt('limituser', 'wrong-password');
        }
        for ($i = 0; $i < 5; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.7'])
                ->loginAttempt('limituser', 'wrong-password')
                ->assertStatus(429);
        }

        $this->assertSame(10, RateLimiter::attempts('auth-login-pair|198.51.100.7|'.$account));
        $this->assertSame(10, RateLimiter::attempts('auth-login-ip|198.51.100.7'));
        $this->assertSame(10, RateLimiter::attempts('auth-login-account|'.$account));
    }

    #[Test]
    public function a_successful_sign_in_gives_back_its_reservation()
    {
        $account = LoginThrottle::accountKey('limituser');
        for ($i = 0; $i < 3; $i++) {
            $this->loginAttempt('limituser', 'password')->assertOk();
        }

        $this->assertSame(0, RateLimiter::attempts('auth-login-account|'.$account));
        $this->assertSame(0, RateLimiter::attempts('auth-login-ip|127.0.0.1'));
    }

    private function throttleRequest(): Request
    {
        return Request::create('/auth/login', 'POST', server: ['REMOTE_ADDR' => '203.0.113.7']);
    }

    #[Test]
    public function a_busy_counter_lock_refuses_the_attempt_and_keeps_no_places()
    {
        $account = LoginThrottle::accountKey('limituser');
        $lock = \Illuminate\Support\Facades\Cache::lock('lock:auth-login-account|'.$account, 30);
        $this->assertTrue($lock->get());

        try {
            $attempt = LoginThrottle::start($this->throttleRequest(), 'limituser');
        } finally {
            $lock->release();
        }

        $this->assertTrue($attempt->refused());
        $this->assertSame(0, (int) RateLimiter::attempts('auth-login-ip|203.0.113.7'));
    }

    #[Test]
    public function a_busy_counter_lock_after_a_right_password_does_not_fail_the_sign_in()
    {
        $attempt = LoginThrottle::start($this->throttleRequest(), 'limituser');
        $lock = \Illuminate\Support\Facades\Cache::lock('lock:auth-login-ip|203.0.113.7', 30);
        $this->assertTrue($lock->get());

        try {
            $attempt->succeeded();
        } finally {
            $lock->release();
        }

        $this->assertSame(1, (int) RateLimiter::attempts('auth-login-ip|203.0.113.7'));
    }
}
