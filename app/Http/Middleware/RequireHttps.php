<?php

namespace App\Http\Middleware;

use Closure;

class RequireHttps
{
    public function handle($request, Closure $next, $guard = null)
    {
        if (!config('app.debug') && !$request->secure() ) {
            return abort(418, "This API does not allow non-secure requests.");
        }

        return $next($request);
    }
}
