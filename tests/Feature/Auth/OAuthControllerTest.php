<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use App\Models\User;
use App\Models\Passport\Client;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class OAuthControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected User $user;
    protected Client $passwordClient;
    protected Client $personalAccessClient;

    protected string $passwordSecret;

    protected function setUp(): void
    {
        parent::setUp();

        $this->passwordSecret = Str::random(40);

        // Create OAuth clients with unique IDs
        $this->passwordClient = Client::factory()->create([
            'name' => 'Test Password Grant Client',
            'secret' => $this->passwordSecret,
            'provider' => 'users',
            'redirect' => 'http://localhost',
            'personal_access_client' => false,
            'password_client' => true,
            'revoked' => false,
        ]);

        $this->personalAccessClient = Client::factory()->create([
            'name' => 'Test Personal Access Client',
            'secret' => Str::random(40),
            'provider' => null,
            'redirect' => 'http://localhost',
            'personal_access_client' => true,
            'password_client' => false,
            'revoked' => false,
        ]);

        // Set up Passport to use our test clients

        // Create test user
        $this->user = User::factory()->create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => Hash::make('testpassword'),
        ]);
    }

    #[Test]
    public function it_can_authenticate_with_valid_credentials()
    {
        $response = $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'testuser',
            'password' => 'testpassword',
            'client_id' => $this->passwordClient->id,
            'client_secret' => $this->passwordSecret,
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'tokenType',
                    'expiresIn',
                    'accessToken'
                ])
                ->assertJson([
                    'tokenType' => 'Bearer'
                ]);

        // Verify the response contains a valid JWT token
        $data = $response->json();
        $this->assertNotEmpty($data['accessToken']);
        $this->assertIsString($data['accessToken']);
        $this->assertIsInt($data['expiresIn']);
        $this->assertGreaterThan(0, $data['expiresIn']);

        // Verify JWT cookie is set
        $response->assertCookie('jwt_token');
    }

    #[Test]
    public function authenticated_bearer_token_can_access_protected_routes()
    {
        // First authenticate to get access token
        $authResponse = $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'testuser',
            'password' => 'testpassword',
            'client_id' => $this->passwordClient->id,
            'client_secret' => $this->passwordSecret,
        ]);

        $authResponse->assertStatus(200);
        $accessToken = $authResponse->json('accessToken');

        // Test Bearer token authentication
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
        ])->getJson('/api/v1/me');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'id',
                    'username',
                    'email'
                ]);

        // Verify returned user data matches our test user
        $responseData = $response->json();
        $this->assertEquals($this->user->id, $responseData['id']);
        $this->assertEquals($this->user->username, $responseData['username']);
        $this->assertEquals($this->user->email, $responseData['email']);
    }

    #[Test]
    public function the_jwt_cookie_is_http_only_strict_and_secure_only_over_https()
    {
        $payload = [
            'grant_type' => 'password',
            'username' => 'testuser',
            'password' => 'testpassword',
            'client_id' => $this->passwordClient->id,
            'client_secret' => $this->passwordSecret,
        ];

        // Plain HTTP is refused outside debug mode (RequireHttps), so the non-Secure case runs in debug.
        config(['app.debug' => true]);
        $overHttp = $this->postJson('http://localhost/auth/login', $payload)->assertOk();
        $cookie = $this->jwtCookieFrom($overHttp);

        $this->assertTrue($cookie->isHttpOnly(), 'jwt_token must not be readable from document.cookie');
        $this->assertSame('strict', strtolower((string) $cookie->getSameSite()));
        $this->assertFalse($cookie->isSecure());

        config(['app.debug' => false]);
        $overHttps = $this->postJson('https://localhost/auth/login', $payload)->assertOk();
        $cookie = $this->jwtCookieFrom($overHttps);

        $this->assertTrue($cookie->isHttpOnly());
        $this->assertTrue($cookie->isSecure());
    }

    private function jwtCookieFrom($response)
    {
        return collect($response->headers->getCookies())
            ->first(fn($cookie) => $cookie->getName() === 'jwt_token');
    }

    #[Test]
    public function comprehensive_dual_authentication_test()
    {
        // 1. Authenticate to get tokens
        $authResponse = $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'testuser',
            'password' => 'testpassword',
            'client_id' => $this->passwordClient->id,
            'client_secret' => $this->passwordSecret,
        ]);

        $authResponse->assertStatus(200);
        $authResponse->assertCookie('jwt_token');

        $accessToken = $authResponse->json('accessToken');
        $cookies = $authResponse->headers->getCookies();
        $jwtCookie = collect($cookies)->first(fn($cookie) => $cookie->getName() === 'jwt_token');
        $cookieToken = $jwtCookie->getValue();

        // 2. Test Bearer token authentication
        $bearerResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
        ])->getJson('/api/v1/me');

        $bearerResponse->assertStatus(200);
        $bearerData = $bearerResponse->json();

        // 3. Test cookie authentication with same token
        $cookieResponse = $this->withCookies([
            'jwt_token' => $cookieToken
        ])->getJson('/api/v1/me');

        // 4. Debugging if cookie auth fails
        if ($cookieResponse->status() !== 200) {
            dump('=== DEBUGGING COOKIE AUTHENTICATION ===');
            dump('Access token: ' . substr($accessToken, 0, 50) . '...');
            dump('Cookie token: ' . substr($cookieToken, 0, 50) . '...');
            dump('Tokens identical: ' . ($accessToken === $cookieToken ? 'YES' : 'NO'));
            dump('Bearer response status: ' . $bearerResponse->status());
            dump('Cookie response status: ' . $cookieResponse->status());
            dump('Cookie response body: ' . $cookieResponse->content());
        }

        $cookieResponse->assertStatus(200);
        $cookieData = $cookieResponse->json();

        // 5. Verify both authentication methods return the same user data
        $this->assertEquals($bearerData['id'], $cookieData['id']);
        $this->assertEquals($bearerData['username'], $cookieData['username']);
        $this->assertEquals($bearerData['email'], $cookieData['email']);
    }

    #[Test]
    public function bearer_token_takes_precedence_over_cookie()
    {
        // Create two different authentication sessions
        $firstAuthResponse = $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'testuser',
            'password' => 'testpassword',
            'client_id' => $this->passwordClient->id,
            'client_secret' => $this->passwordSecret,
        ]);

        $firstToken = $firstAuthResponse->json('accessToken');
        $cookieValue = collect($firstAuthResponse->headers->getCookies())
            ->first(fn($cookie) => $cookie->getName() === 'jwt_token')
            ->getValue();

        // Create a second user and get their token
        $secondUser = User::factory()->create([
            'username' => 'testuser2',
            'email' => 'test2@example.com',
            'password' => Hash::make('testpassword'),
        ]);

        $secondAuthResponse = $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'testuser2',
            'password' => 'testpassword',
            'client_id' => $this->passwordClient->id,
            'client_secret' => $this->passwordSecret,
        ]);

        $secondToken = $secondAuthResponse->json('accessToken');

        // Test with both Bearer token (second user) and cookie (first user)
        // Bearer token should take precedence
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $secondToken,
        ])->withCookies([
            'jwt_token' => $cookieValue
        ])->getJson('/api/v1/me');

        $response->assertStatus(200);
        $responseData = $response->json();

        // Should return second user data (from Bearer token, not cookie)
        $this->assertEquals($secondUser->id, $responseData['id']);
        $this->assertEquals($secondUser->username, $responseData['username']);
    }

    #[Test]
    public function the_dashboard_sign_in_accepts_a_public_client_and_ignores_a_secret_sent_with_it()
    {
        // BAL-41: a public client has no secret to check. Passport ignores one that is sent (as on /oauth/token).
        $publicClient = Client::factory()->password()->create(['secret' => null]);

        $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'testuser',
            'password' => 'testpassword',
            'client_id' => $publicClient->id,
            'client_secret' => Str::random(40),
        ])->assertOk();
    }

    #[Test]
    public function unauthenticated_request_returns_401()
    {
        $response = $this->getJson('/api/v1/me');
        $response->assertStatus(401);
    }
}
