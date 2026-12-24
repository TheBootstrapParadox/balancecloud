<?php

namespace Tests\Feature\Auth;

use App\Http\Middleware\VerifyCsrfToken;
use Tests\TestCase;

/**
 * BAL-48: the web group runs Laravel's forgery check again. The test environment skips it
 * (runningUnitTests), so every test here swaps in the real check for the request.
 */
class CsrfEnforcementTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app->instance(VerifyCsrfToken::class, new class($this->app, $this->app->make('encrypter')) extends VerifyCsrfToken {
            protected function runningUnitTests()
            {
                return false;
            }
        });
    }

    private function assertNotCsrfRefusal($response): void
    {
        $this->assertNotSame(419, $response->getStatusCode(), "The request was refused by the CSRF check");
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function a_cross_site_post_to_a_web_form_without_a_token_is_refused()
    {
        $this->withHeaders(['Sec-Fetch-Site' => 'cross-site'])
            ->post('/contact-us', [])
            ->assertStatus(419);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function a_post_from_a_browser_without_sec_fetch_site_or_a_token_is_refused()
    {
        $this->post('/contact-us', [])->assertStatus(419);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function a_post_carrying_the_session_token_gets_past_the_check()
    {
        $response = $this->withSession(['_token' => 'session-token'])
            ->withHeaders(['Sec-Fetch-Site' => 'cross-site', 'X-CSRF-TOKEN' => 'session-token'])
            ->post('/contact-us', []);
        $this->assertNotCsrfRefusal($response);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function a_same_origin_post_gets_past_the_check()
    {
        $response = $this->withHeaders(['Sec-Fetch-Site' => 'same-origin'])
            ->post('/contact-us', []);
        $this->assertNotCsrfRefusal($response);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function login_is_not_checked_because_it_takes_credentials_not_a_cookie()
    {
        $response = $this->withHeaders(['Sec-Fetch-Site' => 'cross-site'])
            ->postJson('/auth/login', []);
        $this->assertNotCsrfRefusal($response);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function the_token_endpoints_outside_the_web_group_are_not_checked()
    {
        $response = $this->withHeaders(['Sec-Fetch-Site' => 'cross-site'])
            ->postJson('/oauth/token', []);
        $this->assertNotCsrfRefusal($response);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function the_cookie_based_passport_refresh_is_checked()
    {
        $response = $this->withHeaders(['Sec-Fetch-Site' => 'cross-site'])
            ->postJson('/oauth/token/refresh', [])
            ->assertStatus(419);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function a_bearer_sign_out_is_not_checked_for_forgery()
    {
        $response = $this->withHeaders(['Sec-Fetch-Site' => 'cross-site', 'Authorization' => 'Bearer not-a-token'])
            ->deleteJson('/auth/tokens');
        $this->assertNotCsrfRefusal($response);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function a_cookie_sign_out_from_another_site_without_a_token_is_refused()
    {
        $this->withCredentials()
            ->withHeaders(['Sec-Fetch-Site' => 'cross-site'])
            ->withUnencryptedCookies(['jwt_token' => 'some.jwt.value'])
            ->deleteJson('/auth/tokens')
            ->assertStatus(419);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function every_state_changing_web_route_is_checked_except_login()
    {
        // Route middleware keeps the group name "web". The group is expanded by the kernel, so read it there.
        $groups = (new \ReflectionProperty(\App\Http\Kernel::class, 'middlewareGroups'))
            ->getValue(app(\App\Http\Kernel::class));
        $this->assertContains(VerifyCsrfToken::class, $groups['web'], 'The web group must run the CSRF check');

        $exempt = (new \ReflectionProperty(VerifyCsrfToken::class, 'except'))
            ->getValue(app(VerifyCsrfToken::class));
        $this->assertSame(['auth/login'], $exempt);

        $writes = collect(app('router')->getRoutes()->getRoutes())
            ->filter(fn ($route) => array_intersect($route->methods(), ['POST', 'PUT', 'PATCH', 'DELETE']))
            ->filter(fn ($route) => in_array('web', $route->gatherMiddleware(), true))
            ->map(fn ($route) => $route->uri())
            ->values()
            ->all();

        $this->assertGreaterThanOrEqual(10, count($writes));
        $this->assertContains('auth/tokens', $writes);
        $this->assertContains('auth/login', $writes);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function the_admin_dashboard_page_carries_a_csrf_token_for_its_requests()
    {
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('name="csrf-token"', false);
    }

    /** A web page can post these across sites without asking first, so sign-in refuses them. */
    #[\PHPUnit\Framework\Attributes\Test]
    public function login_refuses_the_content_types_a_cross_site_form_can_send()
    {
        foreach (['application/x-www-form-urlencoded', 'multipart/form-data; boundary=x', 'text/plain', 'text/plain; a=/json'] as $type) {
            $this->call('POST', '/auth/login', [], [], [], ['CONTENT_TYPE' => $type, 'HTTP_ACCEPT' => 'application/json'], '{}')
                ->assertStatus(415);
        }
    }
}
