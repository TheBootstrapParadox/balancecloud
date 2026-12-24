<?php

namespace Tests\Feature\Auth;

use App\Models\Passport\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-41: making the dashboard client public must not hand the dashboard scope (or the
 * legacy `*` scope, which passes every scope check) to any other client, on either
 * /auth/login or /oauth/token.
 */
class DashboardScopeTest extends TestCase
{
    use DatabaseTransactions;

    private Client $dashboard;

    private Client $web;

    private Client $cli;

    protected function setUp(): void
    {
        parent::setUp();

        // Public password clients: no stored secret, no allowed-scope list (as passport:client --public makes them).
        $this->dashboard = Client::factory()->password()->create(['secret' => null, 'allowed_scopes' => ['dashboard']]);
        $this->web = Client::factory()->password()->create(['secret' => null]);
        $this->cli = Client::factory()->password()->create(['secret' => null, 'name' => 'BalanceCloud CLI']);
        Client::factory()->personalAccess()->create();

        User::factory()->create(['username' => 'scopeadmin', 'password' => bcrypt('password')])
            ->roles()->attach(Role::firstOrCreate(['name' => 'admin']));
    }

    private function signInOverLogin(Client $client, array $scope)
    {
        return $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'scopeadmin',
            'password' => 'password',
            'client_id' => $client->id,
            'scope' => $scope,
        ]);
    }

    private function signInOverOAuthToken(Client $client, string $scope)
    {
        return $this->postJson('/oauth/token', [
            'grant_type' => 'password',
            'username' => 'scopeadmin',
            'password' => 'password',
            'client_id' => $client->id,
            'scope' => $scope,
        ]);
    }

    #[Test]
    public function the_web_client_cannot_request_the_dashboard_scope_on_login()
    {
        $this->signInOverLogin($this->web, ['dashboard'])
            ->assertStatus(400)
            ->assertJson(['error' => 'invalid_scope']);
    }

    #[Test]
    public function the_cli_client_cannot_request_the_dashboard_scope_on_login()
    {
        $this->signInOverLogin($this->cli, ['dashboard'])
            ->assertStatus(400)
            ->assertJson(['error' => 'invalid_scope']);
    }

    #[Test]
    public function the_legacy_wildcard_scope_is_refused_on_login_for_other_clients()
    {
        $this->signInOverLogin($this->web, ['*'])
            ->assertStatus(400)
            ->assertJson(['error' => 'invalid_scope']);
    }

    #[Test]
    public function the_web_client_gets_no_dashboard_scope_from_oauth_token()
    {
        $token = $this->signInOverOAuthToken($this->web, 'dashboard')->assertOk()->json('accessToken');

        $this->withToken($token)->getJson('/api/admin/v1/users')->assertForbidden();
    }

    #[Test]
    public function the_cli_client_gets_no_dashboard_scope_from_oauth_token()
    {
        $token = $this->signInOverOAuthToken($this->cli, 'dashboard')->assertOk()->json('accessToken');

        $this->withToken($token)->getJson('/api/admin/v1/users')->assertForbidden();
    }

    #[Test]
    public function the_legacy_wildcard_scope_is_not_granted_to_other_clients_from_oauth_token()
    {
        $token = $this->signInOverOAuthToken($this->web, '*')->assertOk()->json('accessToken');

        $this->withToken($token)->getJson('/api/admin/v1/users')->assertForbidden();
    }

    #[Test]
    public function the_dashboard_client_still_gets_the_dashboard_scope_from_oauth_token()
    {
        $token = $this->signInOverOAuthToken($this->dashboard, 'dashboard')->assertOk()->json('accessToken');

        $this->withToken($token)->getJson('/api/admin/v1/users')->assertOk();
    }

    #[Test]
    public function other_clients_still_get_ordinary_scopes_from_oauth_token()
    {
        $token = $this->signInOverOAuthToken($this->web, 'me')->assertOk()->json('accessToken');

        $this->withToken($token)->getJson('/api/v1/me')->assertOk();
    }
}
