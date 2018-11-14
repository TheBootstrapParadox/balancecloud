<?php
namespace App\Http\Middleware;

use App\Models\IpLog;

use Auth;
use Closure;

class LogIpAddress
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        if (!env("APP_DEBUG",TRUE)) {
            $user_id = Auth::id();
            $ip = $request->ip();
            IpLog::create([
                'user_id' => $user_id,
                'ip' => $ip,
            ]);
        }

        return $next($request);
    }
}
