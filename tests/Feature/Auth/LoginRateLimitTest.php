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

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = Client::factory()->password()->create(['secret' => null, 'allowed_scopes' => ['dashboard']]);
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
}
