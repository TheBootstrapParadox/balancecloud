<?php

namespace App\Guards;

use Illuminate\Auth\GuardHelpers;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\Request;
use Laravel\Passport\Guards\TokenGuard;

/**
 * Authenticates the "api" guard from a Bearer header or the jwt_token cookie.
 *
 * Both places are checked by Passport's own TokenGuard, so a token must carry a
 * valid signature, be unexpired and not revoked. The cookie holds a plain access
 * token, so it is passed on as a Bearer header for that check only.
 */
class CookieTokenGuard implements Guard
{
    use GuardHelpers;

    public function __construct(
        UserProvider $provider,
        protected Request $request,
        protected TokenGuard $passport,
    ) {
        $this->provider = $provider;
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

        // A Bearer header (mobile app, CLI, web app) takes precedence over the cookie.
        if (! $this->getTokenFromHeader()) {
            $cookieToken = $this->getTokenFromCookie();

            if (! $cookieToken) {
                return null;
            }

            $this->request->headers->set('Authorization', 'Bearer '.$cookieToken);
        }

        return $this->user = $this->passport->user();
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
