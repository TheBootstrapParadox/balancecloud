<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Http\Request;

/**
 * CSRF check for routes that a cookie can authenticate (BAL-44).
 *
 * Laravel's check is not in the web group, so it is applied per route. A request that
 * carries a Bearer header is not checked: a browser does not attach that header by
 * itself, so it cannot be forged cross-site, and CLI and other API clients keep working.
 */
class PreventCookieRequestForgery extends PreventRequestForgery
{
    public function handle($request, Closure $next)
    {
        if ($request instanceof Request && $request->bearerToken()) {
            return $next($request);
        }

        return parent::handle($request, $next);
    }
}
