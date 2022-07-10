<?php
namespace App\Http\Middleware;

use App\Models\IpAddress;
use App\Models\IpLog;
use App\Models\IpLocation;
use App\Models\IpGeolocation;
use App\Models\UserAgent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

use Closure;
use Log;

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
    public function handle(Request $request, Closure $next, $guard = null)
    {
        if (in_array($request->ip(), ['127.0.0.1', '::1']))  {
            Log::debug("Local");
            return $next($request);
        }

        if (!env("APP_DEBUG",FALSE)) {
        // if (true) {
            $user_agent = UserAgent::firstOrCreate([
                'user_agent' => $request->header('user-agent'),
            ]);

            $ip = IpAddress::firstOrCreate([
                'ip' => $request->ip()
            ]);

            $log = IpLog::create([
                'path' => $request->path(),
                'user_id' => Auth::id(),
                'ip_id' => $ip->id,
                'referer' => $request->header('referer'),
                'user_agent_id' => $user_agent->id,
            ]);

            $loc = IpLocation::firstOrNew([
                'ip_id' => $ip->id
            ]);
            
            if (!$loc->id) {
                Log::debug('No Location');
                $env = env('IPAPI_KEY');
                $ipapi_uri = "https://api.ipapi.com/api/{$ip->ip}?access_key={$env}&hostname=1";
                Log::debug($ipapi_uri);
                $response = Http::get($ipapi_uri);
                if ($response->ok()) {
                    $json = $response->json();
                    Log::debug($response->body());
                    $geo = IpGeolocation::firstOrNew([
                        'geoname_id' => $json['location']['geoname_id'],
                        'zip' => $json['zip'],
                        'city' => $json['city'],
                        'state' => $json['region_code'],
                        'country'  => $json['country_code'],
                    ]);

                    if (!$ip->hostname) {
                        $ip->hostname = $json['hostname'];
                        $ip->save();
                    }
            
                }
                $loc->save();
            }
        }
        return $next($request);
    }
}
