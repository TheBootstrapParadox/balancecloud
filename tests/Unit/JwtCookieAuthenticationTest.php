<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Middleware\JwtCookieAuthentication;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use PHPUnit\Framework\Attributes\Test;

class JwtCookieAuthenticationTest extends TestCase
{
    protected $middleware;

    protected function setUp(): void
    {
        parent::setUp();
        $this->middleware = new JwtCookieAuthentication();
    }

    #[Test]
    public function it_does_not_modify_request_when_authorization_header_exists()
    {
        // Create a request with Authorization header
        $request = Request::create('/api/test', 'GET');
        $request->headers->set('Authorization', 'Bearer existing-token');
        $request->cookies->set('jwt_token', 'cookie-token');

        $next = function ($req) {
            return new Response('OK');
        };

        // Execute middleware
        $this->middleware->handle($request, $next);

        // Should keep the existing Authorization header
        $this->assertEquals('Bearer existing-token', $request->header('Authorization'));
    }

    #[Test]
    public function it_adds_authorization_header_from_cookie_when_header_missing()
    {
        // Create a request without Authorization header but with JWT cookie
        $request = Request::create('/api/test', 'GET');
        $request->cookies->set('jwt_token', 'cookie-jwt-token');

        $next = function ($req) {
            return new Response('OK');
        };

        // Execute middleware
        $this->middleware->handle($request, $next);

        // Should add Authorization header from cookie
        $this->assertEquals('Bearer cookie-jwt-token', $request->header('Authorization'));
    }

    #[Test]
    public function it_does_nothing_when_no_authorization_header_and_no_cookie()
    {
        // Create a request without Authorization header and without JWT cookie
        $request = Request::create('/api/test', 'GET');

        $next = function ($req) {
            return new Response('OK');
        };

        // Execute middleware
        $this->middleware->handle($request, $next);

        // Should not add any Authorization header
        $this->assertNull($request->header('Authorization'));
    }

    #[Test]
    public function it_handles_empty_cookie_value()
    {
        // Create a request with empty JWT cookie
        $request = Request::create('/api/test', 'GET');
        $request->cookies->set('jwt_token', '');

        $next = function ($req) {
            return new Response('OK');
        };

        // Execute middleware
        $this->middleware->handle($request, $next);

        // Should not add Authorization header for empty cookie
        $this->assertNull($request->header('Authorization'));
    }

    #[Test]
    public function it_handles_null_cookie_value()
    {
        // Create a request with null JWT cookie
        $request = Request::create('/api/test', 'GET');
        $request->cookies->set('jwt_token', null);

        $next = function ($req) {
            return new Response('OK');
        };

        // Execute middleware
        $this->middleware->handle($request, $next);

        // Should not add Authorization header for null cookie
        $this->assertNull($request->header('Authorization'));
    }

    #[Test]
    public function it_preserves_other_headers_when_adding_authorization()
    {
        // Create a request with other headers
        $request = Request::create('/api/test', 'GET');
        $request->headers->set('Accept', 'application/json');
        $request->headers->set('Content-Type', 'application/json');
        $request->cookies->set('jwt_token', 'test-token');

        $next = function ($req) {
            return new Response('OK');
        };

        // Execute middleware
        $this->middleware->handle($request, $next);

        // Should preserve existing headers
        $this->assertEquals('application/json', $request->header('Accept'));
        $this->assertEquals('application/json', $request->header('Content-Type'));
        // Should add Authorization header
        $this->assertEquals('Bearer test-token', $request->header('Authorization'));
    }

    #[Test]
    public function it_returns_next_response_unchanged()
    {
        $request = Request::create('/api/test', 'GET');
        $expectedResponse = new Response('Test Response', 200);

        $next = function ($req) use ($expectedResponse) {
            return $expectedResponse;
        };

        $actualResponse = $this->middleware->handle($request, $next);

        $this->assertSame($expectedResponse, $actualResponse);
    }

    #[Test]
    public function it_handles_case_insensitive_authorization_header_check()
    {
        // Test with different case variations of Authorization header
        $testCases = [
            'Authorization',
            'authorization',
            'AUTHORIZATION'
        ];

        foreach ($testCases as $headerName) {
            $request = Request::create('/api/test', 'GET');
            $request->headers->set($headerName, 'Bearer existing-token');
            $request->cookies->set('jwt_token', 'cookie-token');

            $next = function ($req) {
                return new Response('OK');
            };

            $this->middleware->handle($request, $next);

            // Should not override existing authorization header regardless of case
            $this->assertTrue($request->hasHeader('Authorization'));
            // The header value should remain the original
            $this->assertStringContainsString('existing-token', $request->header('Authorization'));
        }
    }

    #[Test]
    public function it_works_with_complex_jwt_token_format()
    {
        // Test with a realistic JWT token format
        $jwtToken = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxIiwianRpIjoiYWJjMTIzIiwiaWF0IjoxNjkzNzA2NDAwLCJuYmYiOjE2OTM3MDY0MDAsImV4cCI6MTY5Mzc5MjgwMCwic3ViIjoiMSIsInNjb3BlcyI6WyJkYXNoYm9hcmQiXX0.example-signature';

        $request = Request::create('/api/test', 'GET');
        $request->cookies->set('jwt_token', $jwtToken);

        $next = function ($req) {
            return new Response('OK');
        };

        $this->middleware->handle($request, $next);

        $this->assertEquals("Bearer {$jwtToken}", $request->header('Authorization'));
    }
}
