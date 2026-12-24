<?php

namespace App\Auth;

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
        $attempt = LoginThrottle::start(request(), $username);
        if ($attempt->refused()) {
            throw new TooManyRequestsHttpException($attempt->retryAfter(), 'Too many sign-in attempts. Try again later.');
        }

        $user = parent::getUserEntityByUserCredentials($username, $password, $grantType, $clientEntity);

        if ($user !== null) {
            $attempt->succeeded();
        }

        return $user;
    }
}
