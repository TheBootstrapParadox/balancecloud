<?php

namespace App\Guards;

use Illuminate\Auth\GuardHelpers;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\Request;
use Laravel\Passport\TokenRepository;
use Laravel\Passport\Guards\TokenGuard as PassportTokenGuard;

class CookieTokenGuard extends PassportTokenGuard implements Guard
{
    use GuardHelpers;

    /**
     * The request instance.
     *
     * @var \Illuminate\Http\Request
     */
    protected $request;

    /**
     * The token repository instance.
     *
     * @var \Laravel\Passport\TokenRepository
     */
    protected $tokens;

    /**
     * Create a new authentication guard.
     *
     * @param  \Illuminate\Contracts\Auth\UserProvider  $provider
     * @param  \Illuminate\Http\Request  $request
     * @param  \Laravel\Passport\TokenRepository  $tokens
     * @return void
     */
    public function __construct(UserProvider $provider, Request $request, TokenRepository $tokens)
    {
        $this->provider = $provider;
        $this->request = $request;
        $this->tokens = $tokens;
    }

    /**
     * Get the currently authenticated user.
     *
     * @return \Illuminate\Contracts\Auth\Authenticatable|null
     */
    public function user()
    {
        if (! is_null($this->user)) {
            return $this->user;
        }

        // First try to get token from Authorization header (for mobile app compatibility)
        $token = $this->getTokenFromHeader();

        // If no header token, try to get from cookie (for web app)
        if (! $token) {
            $token = $this->getTokenFromCookie();
        }

        if (! $token) {
            return null;
        }

        // For JWT tokens, we need to extract the JTI to find the token record
        $tokenId = $this->getTokenIdFromJwt($token);

        if (! $tokenId) {
            return null;
        }

        $tokenModel = $this->tokens->find($tokenId);

        if (! $tokenModel || ! $tokenModel->user) {
            return null;
        }

        // Check if token is expired
        if ($tokenModel->expires_at && $tokenModel->expires_at->isPast()) {
            return null;
        }

        // Set the token on the user so that $user->token() works
        $user = $tokenModel->user;
        $user->withAccessToken($tokenModel);

        return $this->user = $user;
    }

    /**
     * Get the token from the Authorization header.
     *
     * @return string|null
     */
    protected function getTokenFromHeader()
    {
        $header = $this->request->header('Authorization');

        if (! $header || ! str_starts_with($header, 'Bearer ')) {
            return null;
        }

        return substr($header, 7);
    }

    /**
     * Get the token from the jwt_token cookie.
     *
     * @return string|null
     */
    protected function getTokenFromCookie()
    {
        return $this->request->cookie('jwt_token');
    }

    /**
     * Extract the JTI (JWT ID) from a JWT token.
     *
     * @param  string  $jwt
     * @return string|null
     */
    protected function getTokenIdFromJwt($jwt)
    {
        try {
            // JWT tokens have 3 parts separated by dots
            $parts = explode('.', $jwt);
            if (count($parts) !== 3) {
                return null;
            }

            // Decode the payload (second part)
            $payload = base64_decode(str_replace(['-', '_'], ['+', '/'], $parts[1]));
            $data = json_decode($payload, true);

            // Return the JTI (JWT ID) which is used as the token ID in the database
            return $data['jti'] ?? null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Validate a user's credentials.
     *
     * @param  array  $credentials
     * @return bool
     */
    public function validate(array $credentials = [])
    {
        return false; // This guard doesn't support credential validation
    }
}
