<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

/**
 * BAL-44 follow-up: a sign-out must expire the jwt_token cookie even when the token in it is
 * already invalid, so the browser stops sending it. The forgery check still guards the route.
 */
class SignOutCookieTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\Test]
    public function a_sign_out_with_an_already_invalid_cookie_still_expires_the_cookie()
    {
        $response = $this->withCredentials()
            ->withHeaders(['Sec-Fetch-Site' => 'same-origin'])
            ->withUnencryptedCookies(['jwt_token' => 'not.a.token'])
            ->deleteJson('/auth/tokens');

        $response->assertUnauthorized();

        $cookie = collect($response->headers->getCookies())
            ->first(fn ($c) => $c->getName() === 'jwt_token');

        $this->assertNotNull($cookie, 'The 401 sign-out must clear the jwt_token cookie');
        $this->assertNull($cookie->getValue());
        $this->assertLessThan(time(), $cookie->getExpiresTime());
    }
}
