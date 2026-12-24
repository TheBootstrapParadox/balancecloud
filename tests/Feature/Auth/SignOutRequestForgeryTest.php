<?php

namespace Tests\Feature\Auth;

use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-44: sign-out is a cookie-authenticated DELETE, so it needs the CSRF check.
 * The test environment skips Laravel's own forgery check, so these tests run the
 * real check with runningUnitTests() forced to false.
 */
class SignOutRequestForgeryTest extends TestCase
{
    private function enforcingMiddleware(): VerifyCsrfToken
    {
        return new class(app(), app('encrypter')) extends VerifyCsrfToken {
            protected function runningUnitTests()
            {
                return false;
            }
        };
    }

    private function signedOutRequest(array $headers, ?string $cookie = null): Request
    {
        $request = Request::create('/auth/tokens', 'DELETE', [], $cookie ? ['jwt_token' => $cookie] : [], [], $headers);
        $session = app('session.store');
        $session->start();
        $request->setLaravelSession($session);

        return $request;
    }

    #[Test]
    public function a_cross_site_cookie_sign_out_without_a_token_is_refused()
    {
        $request = $this->signedOutRequest(['HTTP_SEC_FETCH_SITE' => 'cross-site'], 'some.jwt.value');

        $this->expectException(TokenMismatchException::class);

        $this->enforcingMiddleware()->handle($request, fn () => response('ok'));
    }

    #[Test]
    public function a_same_origin_cookie_sign_out_from_the_admin_client_is_allowed()
    {
        $request = $this->signedOutRequest(['HTTP_SEC_FETCH_SITE' => 'same-origin'], 'some.jwt.value');

        $response = $this->enforcingMiddleware()->handle($request, fn () => response('ok'));

        $this->assertSame('ok', $response->getContent());
    }

    #[Test]
    public function a_cross_site_cookie_sign_out_with_the_session_token_is_allowed()
    {
        $request = $this->signedOutRequest(['HTTP_SEC_FETCH_SITE' => 'cross-site'], 'some.jwt.value');
        $request->headers->set('X-CSRF-TOKEN', $request->session()->token());

        $response = $this->enforcingMiddleware()->handle($request, fn () => response('ok'));

        $this->assertSame('ok', $response->getContent());
    }

    #[Test]
    public function a_bearer_sign_out_from_a_non_browser_client_is_not_checked_for_forgery()
    {
        $request = $this->signedOutRequest(['HTTP_AUTHORIZATION' => 'Bearer some.jwt.value']);

        $response = $this->enforcingMiddleware()->handle($request, fn () => response('ok'));

        $this->assertSame('ok', $response->getContent());
    }

    #[Test]
    public function the_sign_out_route_runs_the_forgery_check()
    {
        $route = collect(app('router')->getRoutes()->getRoutes())
            ->first(fn ($route) => $route->uri() === 'auth/tokens' && in_array('DELETE', $route->methods(), true));

        $this->assertNotNull($route, 'DELETE /auth/tokens must exist');
        $this->assertContains('web', $route->gatherMiddleware(), 'The sign-out route is in the web group');
        $groups = (new \ReflectionProperty(\App\Http\Kernel::class, 'middlewareGroups'))
            ->getValue(app(\App\Http\Kernel::class));
        $this->assertContains(VerifyCsrfToken::class, $groups['web']);
    }
}
