<?php

namespace App\Http\Middleware;

use Closure;

class Mine
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // dd($request->user(), $request->path());

        return $next($request);
    }

}
