<?php

namespace Tests\Feature\Auth;

use App\Models\Passport\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Sign-in and refresh through /oauth/token, as the web app and CLI do them.
 */
class TokenGrantTest extends TestCase
{
    use DatabaseTransactions;

    private Client $client;

    private string $secret;

    protected function setUp(): void
    {
        parent::setUp();

        $this->secret = Str::random(40);
        $this->client = Client::factory()->password()->create([
            'secret' => $this->secret,
            'redirect' => 'http://localhost',
        ]);

        User::factory()->create(['username' => 'grantuser']);
    }

    private function requestToken(array $grant, bool $withSecret = true)
    {
        $body = $grant + [
            'client_id' => $this->client->id,
            'scope' => 'me',
        ];
        if ($withSecret) {
            $body['client_secret'] = $this->secret;
        }

        return $this->postJson('/oauth/token', $body);
    }

    private function signIn(string $password = 'password', bool $withSecret = true)
    {
        return $this->requestToken(
            ['grant_type' => 'password', 'username' => 'grantuser', 'password' => $password],
            $withSecret,
        );
    }

    #[Test]
    public function sign_in_returns_tokens_that_open_protected_routes()
    {
        $response = $this->signIn()->assertOk()->assertJsonStructure(['accessToken', 'refreshToken', 'expiresIn']);

        $this->withToken($response->json('accessToken'))
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonFragment(['username' => 'grantuser']);
    }

    #[Test]
    public function sign_in_with_a_wrong_password_is_refused()
    {
        // The web app recognises a bad password by this response.
        $this->signIn('not-the-password')
            ->assertStatus(401)
            ->assertExactJson([
                'message' => 'The username/password provided did not match any active user.',
                'status' => 401,
                'error' => 'The user credentials were incorrect.',
            ]);
    }

    #[Test]
    public function a_refresh_token_returns_new_tokens()
    {
        $first = $this->signIn()->assertOk();

        $second = $this->requestToken([
            'grant_type' => 'refresh_token',
            'refresh_token' => $first->json('refreshToken'),
        ])->assertOk()->assertJsonStructure(['accessToken', 'refreshToken']);

        $this->assertNotSame($first->json('accessToken'), $second->json('accessToken'));

        $this->withToken($second->json('accessToken'))->getJson('/api/v1/me')->assertOk();
    }

    #[Test]
    public function a_public_client_signs_in_without_a_secret()
    {
        $this->client->update(['secret' => null]);

        $response = $this->signIn(withSecret: false)->assertOk()
            ->assertJsonStructure(['accessToken', 'refreshToken', 'expiresIn']);

        $this->withToken($response->json('accessToken'))->getJson('/api/v1/me')->assertOk();
    }

    #[Test]
    public function a_public_client_refreshes_without_a_secret()
    {
        $this->client->update(['secret' => null]);
        $first = $this->signIn(withSecret: false)->assertOk();

        $this->requestToken([
            'grant_type' => 'refresh_token',
            'refresh_token' => $first->json('refreshToken'),
        ], withSecret: false)->assertOk()->assertJsonStructure(['accessToken', 'refreshToken']);
    }

    #[Test]
    public function an_installed_app_still_refreshes_after_the_client_became_public()
    {
        // Tokens issued while the client was confidential, as installed apps hold them.
        $first = $this->signIn()->assertOk();

        $this->client->update(['secret' => null]);

        // The old app still sends its former secret. Passport ignores it for a public client.
        $this->requestToken([
            'grant_type' => 'refresh_token',
            'refresh_token' => $first->json('refreshToken'),
        ])->assertOk()->assertJsonStructure(['accessToken', 'refreshToken']);
    }

    #[Test]
    public function a_public_client_ignores_a_secret_sent_with_a_sign_in()
    {
        $this->client->update(['secret' => null]);

        $this->signIn()->assertOk()->assertJsonStructure(['accessToken', 'refreshToken']);
    }
}
