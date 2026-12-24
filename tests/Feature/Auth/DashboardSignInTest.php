<?php

namespace Tests\Feature\Auth;

use App\Models\Passport\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * The admin dashboard signs in through /auth/login with no client secret (BAL-41),
 * then calls the admin API. The admin role and the dashboard scope still gate the API.
 */
class DashboardSignInTest extends TestCase
{
    use DatabaseTransactions;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = Client::factory()->password()->create([
            'secret' => null,
            'allowed_scopes' => ['dashboard'],
        ]);
        Client::factory()->personalAccess()->create();
        User::factory()->create(['username' => 'dashboardadmin', 'password' => bcrypt('password')])
            ->roles()->attach(Role::firstOrCreate(['name' => 'admin']));
    }

    private function signIn(array $scope = ['dashboard'])
    {
        return $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'dashboardadmin',
            'password' => 'password',
            'client_id' => $this->client->id,
            'scope' => $scope,
        ]);
    }

    #[Test]
    public function a_dashboard_token_opens_the_admin_api_without_a_client_secret()
    {
        $token = $this->signIn()->assertOk()->json('accessToken');

        $this->withToken($token)->getJson('/api/admin/v1/users')->assertOk();
    }

    #[Test]
    public function a_token_without_the_dashboard_scope_is_refused_by_the_admin_api()
    {
        $token = $this->signIn([])->assertOk()->json('accessToken');

        // A valid token that lacks the scope is forbidden, not a server error (BAL-33).
        $this->withToken($token)->getJson('/api/admin/v1/users')->assertForbidden();
    }

    #[Test]
    public function a_user_who_is_not_an_admin_is_refused_by_the_admin_api()
    {
        User::factory()->create(['username' => 'plainuser', 'password' => bcrypt('password')]);

        $token = $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'plainuser',
            'password' => 'password',
            'client_id' => $this->client->id,
            'scope' => ['dashboard'],
        ])->assertOk()->json('accessToken');

        $this->withToken($token)->getJson('/api/admin/v1/users')->assertForbidden();
    }
}
