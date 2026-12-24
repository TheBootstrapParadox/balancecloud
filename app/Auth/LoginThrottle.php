<?php

namespace App\Auth;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * BAL-41: limits failed password sign-ins. /auth/login and the password grant of /oauth/token
 * share these counters. Only failures count, and only after the client has been verified.
 */
class LoginThrottle
{
    private const WINDOW_SECONDS = 60;

    /**
     * Seconds until the sign-in may be tried again, or null when no limit is reached.
     * Does not count anything. A locked account is refused even with the right password.
     */
    public static function retryAfter(Request $request, mixed $username): ?int
    {
        foreach (self::limits($request, $username) as $key => $max) {
            if (RateLimiter::tooManyAttempts($key, $max)) {
                return RateLimiter::availableIn($key);
            }
        }

        return null;
    }

    /** Counts one failed password check against every limit. */
    public static function recordFailure(Request $request, mixed $username): void
    {
        foreach (array_keys(self::limits($request, $username)) as $key) {
            RateLimiter::hit($key, self::WINDOW_SECONDS);
        }
    }

    public static function tooManyResponse(int $retryAfter): JsonResponse
    {
        return response()->json([
            'error' => 'too_many_attempts',
            'error_description' => 'Too many sign-in attempts. Try again later.',
        ], 429)->header('Retry-After', (string) $retryAfter);
    }

    /** @return array<string, int> counter key => maximum failures per window */
    private static function limits(Request $request, mixed $username): array
    {
        $ip = (string) $request->ip();
        $account = self::accountKey($username);

        return [
            'auth-login-ip|'.$ip => 60,                 // one IP, any account
            'auth-login-pair|'.$ip.'|'.$account => 10,  // one IP, one account
            'auth-login-account|'.$account => 20,       // one account, any IP
        ];
    }

    /**
     * The account the name resolves to, so case, accents, e-mail and username share one
     * counter. An unknown name gets a normalised key, the same for every spelling.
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
