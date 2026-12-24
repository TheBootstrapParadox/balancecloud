<?php

namespace Tests\Feature\Auth;

use App\Models\Passport\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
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
}
