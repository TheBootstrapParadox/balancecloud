<?php

namespace App\Http\Controllers\Auth;

use App\Auth\LoginThrottle;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Laravel\Passport\Exceptions\OAuthServerException;
use Laravel\Passport\Http\Controllers\AccessTokenController as PassportAccessTokenController;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Symfony\Component\HttpFoundation\Response;

/**
 * Passport's token errors are HttpResponseExceptions, which the router answers
 * itself. Rendering them here keeps the responses our clients already handle.
 */
class AccessTokenController extends PassportAccessTokenController
{
    public function issueToken(ServerRequestInterface $psrRequest, ResponseInterface $psrResponse): Response
    {
        // BAL-41: password sign-in on /oauth/token shares the /auth/login limit. Refresh and other grants are not limited.
        if (request()->input('grant_type') === 'password' && $response = LoginThrottle::enforce(request())) {
            return $response;
        }

        try {
            return parent::issueToken($psrRequest, $psrResponse);
        } catch (OAuthServerException $exception) {
            return app(ExceptionHandler::class)->render(request(), $exception);
        }
    }
}
