<?php
namespace App\Http\Middleware;

use App\Models\IpLog;

use Illuminate\Support\Facades\Auth;
use Closure;

class LogIpAddress
{

    private function getUser() {

    }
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
        if (!env("APP_DEBUG",FALSE)) {
            $user_id = Auth::id();
            $ip = $request->ip();
            IpLog::create([
                'path' => $request->path(),
                'user_id' => $user_id,
                'ip' => $ip,
            ]);
        }

        return $next($request);
    }
}
