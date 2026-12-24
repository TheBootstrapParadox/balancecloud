<?php

namespace Tests\Feature\Auth;

use App\Models\Passport\Token;
use App\Models\Passport\Client;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-28: only tokens that Passport signed, that are not revoked and not expired
 * may authenticate, whether they arrive as a Bearer header or in the jwt_token cookie.
 */
class TokenValidationTest extends TestCase
{
    use DatabaseTransactions;

    private Client $passwordClient;

    private string $secret;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->secret = Str::random(40);
        $this->passwordClient = Client::factory()->create([
            'name' => 'Token Validation Client',
            'secret' => $this->secret,
            'provider' => 'users',
            'redirect' => 'http://localhost',
            'personal_access_client' => false,
            'password_client' => true,
            'revoked' => false,
        ]);

        Client::factory()->personalAccess()->create();

        $this->user = User::factory()->create([
            'username' => 'tokenuser',
            'email' => 'tokenuser@example.com',
            'password' => Hash::make('testpassword'),
        ]);
    }

    /** Signs in through /auth/login and returns [accessToken, cookieValue]. */
    private function issueToken(): array
    {
        $response = $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'tokenuser',
            'password' => 'testpassword',
            'client_id' => $this->passwordClient->id,
            'client_secret' => $this->secret,
        ])->assertOk();

        $cookie = collect($response->headers->getCookies())
            ->first(fn ($c) => $c->getName() === 'jwt_token');

        return [$response->json('accessToken'), $cookie->getValue()];
    }

    /**
     * Each request gets fresh guards, so a user resolved by one request cannot
     * leak into the next one in the same test.
     */
    private function fresh(): void
    {
        $this->app['auth']->forgetGuards();
    }

    private function meWithBearer(string $token)
    {
        $this->fresh();

        return $this->withHeaders(['Authorization' => 'Bearer '.$token])->getJson('/api/v1/me');
    }

    private function meWithCookie(string $token)
    {
        $this->fresh();

        return $this->withCredentials()
            ->withUnencryptedCookies(['jwt_token' => $token])
            ->getJson('/api/v1/me');
    }

    private function signOutWithBearer(string $token)
    {
        $this->fresh();

        return $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->deleteJson('/auth/tokens/'.$token);
    }

    private function signOutWithCookie(string $token)
    {
        $this->fresh();

        return $this->withCredentials()
            ->withUnencryptedCookies(['jwt_token' => $token])
            ->deleteJson('/auth/tokens/'.$token);
    }

    /** Re-signs a token's payload with a different key while keeping its jti. */
    private function forgedWithOtherKey(string $jwt): string
    {
        $payload = json_decode(base64_decode(strtr(explode('.', $jwt)[1], '-_', '+/')), true);
        $payload['sub'] = (string) User::factory()->create()->id;

        return JWT::encode($payload, str_repeat('not-the-passport-key', 4), 'HS256');
    }

    /** Keeps a real token's header and signature but changes the subject it names. */
    private function alteredPayload(string $jwt): string
    {
        [$header, $payload, $signature] = explode('.', $jwt);
        $data = json_decode(base64_decode(strtr($payload, '-_', '+/')), true);
        $data['sub'] = (string) User::factory()->create()->id;
        $encoded = rtrim(strtr(base64_encode(json_encode($data)), '+/', '-_'), '=');

        return "$header.$encoded.$signature";
    }

    private function unsigned(string $jwt): string
    {
        [$header, $payload] = explode('.', $jwt);

        return "$header.$payload.";
    }

    #[Test]
    public function a_valid_bearer_token_is_accepted()
    {
        [$token] = $this->issueToken();

        $this->meWithBearer($token)->assertOk()->assertJsonPath('id', $this->user->id);
    }

    #[Test]
    public function a_valid_cookie_token_is_accepted()
    {
        [, $cookie] = $this->issueToken();

        $this->meWithCookie($cookie)->assertOk()->assertJsonPath('id', $this->user->id);
    }

    #[Test]
    public function a_forged_signature_is_refused_in_both_places()
    {
        [$token] = $this->issueToken();
        $forged = $this->forgedWithOtherKey($token);

        $this->meWithBearer($forged)->assertUnauthorized();
        $this->meWithCookie($forged)->assertUnauthorized();
    }

    #[Test]
    public function an_altered_payload_with_the_original_signature_is_refused()
    {
        [$token] = $this->issueToken();
        $altered = $this->alteredPayload($token);

        $this->meWithBearer($altered)->assertUnauthorized();
        $this->meWithCookie($altered)->assertUnauthorized();
    }

    #[Test]
    public function an_unsigned_token_is_refused()
    {
        [$token] = $this->issueToken();
        $unsigned = $this->unsigned($token);

        $this->meWithBearer($unsigned)->assertUnauthorized();
        $this->meWithCookie($unsigned)->assertUnauthorized();
    }

    #[Test]
    public function a_revoked_token_is_refused_even_though_it_is_not_expired()
    {
        [$token] = $this->issueToken();
        $tokenId = $this->tokenIdOf($token);
        Token::query()->whereKey($tokenId)->update(['revoked' => true]);

        $this->meWithBearer($token)->assertUnauthorized();
        $this->meWithCookie($token)->assertUnauthorized();
    }

    #[Test]
    public function a_deleted_token_is_refused()
    {
        [$token] = $this->issueToken();
        Token::query()->whereKey($this->tokenIdOf($token))->delete();

        $this->meWithBearer($token)->assertUnauthorized();
    }

    #[Test]
    public function an_expired_token_is_refused()
    {
        [$token] = $this->issueToken();
        $expired = $this->expiredWithPassportKey($token);

        $this->meWithBearer($expired)->assertUnauthorized();
        $this->meWithCookie($expired)->assertUnauthorized();
    }

    /** Re-signs a real token's claims with Passport's private key, but with an exp in the past. */
    private function expiredWithPassportKey(string $jwt): string
    {
        $payload = json_decode(base64_decode(strtr(explode('.', $jwt)[1], '-_', '+/')), true);
        $payload['iat'] = time() - 7200;
        $payload['nbf'] = time() - 7200;
        $payload['exp'] = time() - 3600;

        return JWT::encode(
            $payload,
            file_get_contents(Passport::keyPath('oauth-private.key')),
            'RS256',
        );
    }

    #[Test]
    public function signing_out_revokes_the_token_that_made_the_request()
    {
        [$token] = $this->issueToken();

        $this->signOutWithBearer($token)->assertOk();

        $this->meWithBearer($token)->assertUnauthorized();
    }

    #[Test]
    public function signing_out_with_a_cookie_revokes_that_token()
    {
        [, $cookie] = $this->issueToken();

        $this->signOutWithCookie($cookie)->assertOk();

        $this->meWithCookie($cookie)->assertUnauthorized();
    }

    #[Test]
    public function signing_out_does_not_revoke_another_token_of_the_same_user()
    {
        [$first] = $this->issueToken();
        [$second] = $this->issueToken();

        $this->signOutWithBearer($first)->assertOk();

        $this->meWithBearer($second)->assertOk();
    }

    #[Test]
    public function signing_out_with_a_cookie_needs_no_token_in_the_url()
    {
        [, $cookie] = $this->issueToken();

        $this->fresh();
        $this->withCredentials()
            ->withUnencryptedCookies(['jwt_token' => $cookie])
            ->deleteJson('/auth/tokens')
            ->assertOk();

        $this->meWithCookie($cookie)->assertUnauthorized();
    }

    #[Test]
    public function signing_out_with_a_bearer_needs_no_token_in_the_url()
    {
        [$token] = $this->issueToken();

        $this->fresh();
        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->deleteJson('/auth/tokens')
            ->assertOk();

        $this->meWithBearer($token)->assertUnauthorized();
    }

    #[Test]
    public function an_unauthenticated_sign_out_revokes_nothing_and_is_refused()
    {
        [$token] = $this->issueToken();

        $this->fresh();
        $this->deleteJson('/auth/tokens/'.$token)->assertUnauthorized();
        $this->meWithBearer($token)->assertOk();
    }

    private function tokenIdOf(string $jwt): string
    {
        return json_decode(base64_decode(strtr(explode('.', $jwt)[1], '-_', '+/')), true)['jti'];
    }
}
