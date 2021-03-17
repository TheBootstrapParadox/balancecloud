<?php
namespace App\Http\Middleware;

use App\Models\IpLog;
use App\Models\UserAgent;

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
            $user_agent = UserAgent::firstOrCreate([
              'user_agent' => $request->header('user-agent')
            ]);
            IpLog::create([
                'path' => $request->path(),
                'user_id' => $user_id,
                'ip' => $ip,
                'referer' => $request->header('user-referer'),
                'user_agent_id' => $user_agent->id,
            ]);
        }
        return $next($request);
    }
}
