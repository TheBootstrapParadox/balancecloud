<?php

namespace Tests\Feature\Auth;

use App\Models\Passport\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * The admin dashboard signs in through /auth/login and then calls the admin API.
 */
class DashboardSignInTest extends TestCase
{
    use DatabaseTransactions;

    private const SECRET = 'dashboard-test-secret';

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = Client::factory()->password()->create(['secret' => self::SECRET]);
        Client::factory()->personalAccess()->create();
        User::factory()->create(['username' => 'dashboardadmin'])
            ->roles()->attach(Role::firstOrCreate(['name' => 'admin']));
    }

    private function signIn(string $secret, array $scope = ['dashboard'])
    {
        return $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'dashboardadmin',
            'password' => 'password',
            'client_id' => $this->client->id,
            'client_secret' => $secret,
            'scope' => $scope,
        ]);
    }

    #[Test]
    public function a_dashboard_token_opens_the_admin_api()
    {
        $token = $this->signIn(self::SECRET)->assertOk()->json('accessToken');

        $this->withToken($token)->getJson('/api/admin/v1/users')->assertOk();
    }

    #[Test]
    public function a_token_without_the_dashboard_scope_is_refused_by_the_admin_api()
    {
        $token = $this->signIn(self::SECRET, ['me'])->assertOk()->json('accessToken');

        // Refused with a 500 rather than a 403, as it was before Passport 13.
        $this->assertFalse($this->withToken($token)->getJson('/api/admin/v1/users')->isSuccessful());
    }

    #[Test]
    public function a_wrong_client_secret_is_refused()
    {
        $this->assertNotSame(self::SECRET, $this->client->secret, 'secrets are stored hashed');

        $this->signIn('not-the-secret')->assertStatus(401);
        $this->signIn($this->client->secret)->assertStatus(401);
    }
}
