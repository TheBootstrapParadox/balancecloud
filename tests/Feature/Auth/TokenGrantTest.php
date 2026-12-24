<?php

namespace Tests\Feature\Auth;

use App\Models\Passport\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Sign-in and refresh through /oauth/token, as the web app and CLI do them.
 */
class TokenGrantTest extends TestCase
{
    use DatabaseTransactions;

    private const SECRET = 'token-grant-test-secret';

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = Client::factory()->password()->create([
            'secret' => self::SECRET,
            'redirect' => 'http://localhost',
        ]);

        User::factory()->create(['username' => 'grantuser']);
    }

    private function requestToken(array $grant)
    {
        return $this->postJson('/oauth/token', $grant + [
            'client_id' => $this->client->id,
            'client_secret' => self::SECRET,
            'scope' => 'me',
        ]);
    }

    private function signIn(string $password = 'password')
    {
        return $this->requestToken(['grant_type' => 'password', 'username' => 'grantuser', 'password' => $password]);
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
}
