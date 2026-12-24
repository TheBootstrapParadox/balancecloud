<?php

namespace Tests\Feature\Auth;

use App\Models\Passport\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-36: /auth/login only serves live password clients, and only the scopes
 * the client may have.
 */
class LoginClientPolicyTest extends TestCase
{
    use DatabaseTransactions;

    private string $secret;

    protected function setUp(): void
    {
        parent::setUp();

        $this->secret = Str::random(40);
        Client::factory()->personalAccess()->create();
        User::factory()->create(['username' => 'policyuser', 'password' => bcrypt('password')])
            ->roles()->attach(Role::firstOrCreate(['name' => 'admin']));
    }

    private function client(array $attributes = []): Client
    {
        return Client::factory()->password()->create(['secret' => $this->secret] + $attributes);
    }

    private function login(Client $client, array $extra = [])
    {
        return $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'policyuser',
            'password' => 'password',
            'client_id' => $client->id,
            'client_secret' => $this->secret,
        ] + $extra);
    }

    #[Test]
    public function a_public_client_signs_in_without_a_secret()
    {
        $client = Client::factory()->password()->create(['secret' => null]);

        $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'policyuser',
            'password' => 'password',
            'client_id' => $client->id,
        ])->assertOk();
    }

    #[Test]
    public function a_confidential_client_needs_its_secret()
    {
        $client = $this->client();
        $body = ['grant_type' => 'password', 'username' => 'policyuser', 'password' => 'password', 'client_id' => $client->id];

        $this->postJson('/auth/login', $body)->assertStatus(401)->assertJson(['error' => 'invalid_client']);
        $this->postJson('/auth/login', $body + ['client_secret' => 'not-the-secret'])
            ->assertStatus(401)
            ->assertJson(['error' => 'invalid_client']);
    }

    #[Test]
    public function a_revoked_client_cannot_sign_in()
    {
        $client = $this->client(['revoked' => true]);

        $this->login($client)->assertStatus(401)->assertJson(['error' => 'invalid_client']);
    }

    #[Test]
    public function a_personal_access_client_cannot_use_the_password_grant()
    {
        $client = Client::factory()->personalAccess()->create(['secret' => $this->secret]);

        $this->login($client)->assertStatus(401)->assertJson(['error' => 'invalid_client']);
    }

    #[Test]
    public function an_unknown_scope_is_refused()
    {
        $client = $this->client();

        $this->login($client, ['scope' => ['no-such-scope']])
            ->assertStatus(400)
            ->assertJson(['error' => 'invalid_scope']);
    }

    #[Test]
    public function a_scope_outside_the_clients_allowed_list_is_refused()
    {
        $client = $this->client(['allowed_scopes' => ['dashboard']]);

        $this->login($client, ['scope' => ['me']])
            ->assertStatus(400)
            ->assertJson(['error' => 'invalid_scope']);
    }

    #[Test]
    public function a_scope_inside_the_clients_allowed_list_is_granted()
    {
        $client = $this->client(['allowed_scopes' => ['dashboard']]);

        $this->login($client, ['scope' => ['dashboard']])->assertOk();
    }

    #[Test]
    public function no_requested_scope_is_granted_when_the_client_allows_none()
    {
        $client = $this->client();

        $this->login($client)->assertOk();
    }
}
