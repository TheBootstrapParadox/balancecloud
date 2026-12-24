<?php

namespace App\Auth;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * BAL-41: limits password sign-in attempts. /auth/login and the password grant of
 * /oauth/token share these counters, so one route cannot be used to bypass the other.
 */
class LoginThrottle
{
    private const WINDOW_SECONDS = 60;

    /**
     * Returns a 429 response when a limit is reached. Otherwise counts the attempt and returns null.
     * Every password attempt is counted, whether or not the password is right.
     */
    public static function enforce(Request $request): ?JsonResponse
    {
        $ip = (string) $request->ip();
        $account = self::accountKey($request->input('username'));

        $limits = [
            'auth-login-ip|'.$ip => 60,                      // one IP, any account
            'auth-login-pair|'.$ip.'|'.$account => 10,       // one IP, one account
            'auth-login-account|'.$account => 20,            // one account, any IP
        ];

        foreach ($limits as $key => $max) {
            if (RateLimiter::tooManyAttempts($key, $max)) {
                return response()->json([
                    'error' => 'too_many_attempts',
                    'error_description' => 'Too many sign-in attempts. Try again later.',
                ], 429)->header('Retry-After', (string) RateLimiter::availableIn($key));
            }
        }

        foreach (array_keys($limits) as $key) {
            RateLimiter::hit($key, self::WINDOW_SECONDS);
        }

        return null;
    }

    /**
     * Keys on the account the sign-in resolves to, so spellings, e-mail and username share
     * one bucket. An unknown name gets a normalised key, which is the same for every spelling.
     */
    public static function accountKey(mixed $username): string
    {
        if (! is_string($username) || trim($username) === '') {
            return 'none';
        }

        $user = User::where('username', $username)->orWhere('email', $username)->first();
        if ($user) {
            return 'id:'.$user->getKey();
        }

        return 'name:'.Str::lower(Str::ascii(trim($username)));
    }
}
