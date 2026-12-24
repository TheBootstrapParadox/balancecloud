<?php

namespace App\Auth;

use App\Models\User;
use Illuminate\Cache\RateLimiting\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * BAL-41: one password sign-in attempt. It reserves a place in each limit before the password
 * is checked, so attempts still in flight count. A refused attempt gives its places back. A
 * successful sign-in gives back its place, so only failures stay counted. /auth/login and the
 * password grant of /oauth/token share these counters.
 *
 * The counters are changed under a cache lock. The file store increments without a lock, so
 * the lock is what keeps concurrent attempts from losing counts on that store.
 */
final class LoginThrottle
{
    private const WINDOW_SECONDS = 60;

    private const LOCK_NAME = 'auth-login-counters';

    /** @param list<string> $reserved counter keys this attempt holds a place in */
    private function __construct(private readonly array $reserved, private readonly ?int $retryAfter)
    {
    }

    /** Reserves this attempt, or returns a refused attempt that holds nothing. */
    public static function start(Request $request, mixed $username): self
    {
        $limits = self::limits($request, $username);

        try {
            return Cache::lock(self::LOCK_NAME, 5)->block(3, function () use ($limits) {
                $reserved = [];
                foreach ($limits as $key => $max) {
                    $reserved[] = $key;
                    if (RateLimiter::hit($key, self::WINDOW_SECONDS) > $max) {
                        self::giveBack($reserved);

                        return new self([], RateLimiter::availableIn($key));
                    }
                }

                return new self(array_keys($limits), null);
            });
        } catch (LockTimeoutException) {
            // Fail closed: if the counters cannot be read safely, refuse for a moment.
            return new self([], 1);
        }
    }

    public function refused(): bool
    {
        return $this->retryAfter !== null;
    }

    public function retryAfter(): int
    {
        return (int) $this->retryAfter;
    }

    /** The password was right: give back this attempt's place, so only failures count. */
    public function succeeded(): void
    {
        if ($this->reserved === []) {
            return;
        }

        try {
            Cache::lock(self::LOCK_NAME, 5)->block(3, fn () => self::giveBack($this->reserved));
        } catch (LockTimeoutException) {
            // Keep the place: the attempt then counts as a failure, which is the safe side.
        }
    }

    public static function tooManyResponse(int $retryAfter): JsonResponse
    {
        return response()->json([
            'error' => 'too_many_attempts',
            'error_description' => 'Too many sign-in attempts. Try again later.',
        ], 429)->header('Retry-After', (string) $retryAfter);
    }

    /** Must run under the lock. Never takes the lock itself. */
    private static function giveBack(array $keys): void
    {
        foreach ($keys as $key) {
            // Laravel stores a limiter's count under the cleaned key. Only decrement a live count.
            if (RateLimiter::attempts($key) > 0) {
                Cache::decrement(RateLimiter::cleanRateLimiterKey($key));
            }
        }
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
