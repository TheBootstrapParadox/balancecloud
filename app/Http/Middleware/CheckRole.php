<?php

namespace App\Http\Middleware;

use Log, Closure;

class CheckRole
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
    public function handle($request, Closure $next, $role)
    {
        Log::debug($role);
        if (! $request->user()->hasRole($role)) {
            return abort(403, "Forbidden");
        }

        return $next($request);
    }

}
