<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Http\Middleware\CheckClientCredentials;

class JwtCookieAuthentication
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Debug logging
        \Log::info('JwtCookieAuthentication middleware called', [
            'path' => $request->path(),
            'has_auth_header' => $request->hasHeader('Authorization'),
            'has_jwt_cookie' => $request->hasCookie('jwt_token'),
            'jwt_cookie_preview' => $request->cookie('jwt_token') ? substr($request->cookie('jwt_token'), 0, 50) . '...' : null,
        ]);

        // Check if Authorization header is present
        if (!$request->hasHeader('Authorization')) {
            // Look for JWT token in cookies
            $token = $request->cookie('jwt_token');
            if ($token) {
                // Add the token to the Authorization header
                $request->headers->set('Authorization', 'Bearer ' . $token);
                \Log::info('Added Authorization header from JWT cookie');
            }
        }

        return $next($request);
    }
}
