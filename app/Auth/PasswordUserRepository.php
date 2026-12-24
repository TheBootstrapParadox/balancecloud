<?php

namespace App\Auth;

use Illuminate\Support\Facades\RateLimiter;
use League\OAuth2\Server\Entities\ClientEntityInterface;
use League\OAuth2\Server\Entities\UserEntityInterface;
use Laravel\Passport\Bridge\UserRepository;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

/**
 * BAL-41: the password grant of /oauth/token checks credentials here, after the client has been
 * verified and before the password is read. Every password sign-in goes through this, whatever
 * the body type, so no request format can skip the limit.
 */
class PasswordUserRepository extends UserRepository
{
    public function getUserEntityByUserCredentials(
        string $username,
        string $password,
        string $grantType,
        ClientEntityInterface $clientEntity
    ): ?UserEntityInterface {
        $request = request();

        if (($retry = LoginThrottle::retryAfter($request, $username)) !== null) {
            throw new TooManyRequestsHttpException($retry, 'Too many sign-in attempts. Try again later.');
        }

        $user = parent::getUserEntityByUserCredentials($username, $password, $grantType, $clientEntity);

        if ($user === null) {
            LoginThrottle::recordFailure($request, $username);
        }

        return $user;
    }
}
