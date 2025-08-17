<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [

        // \App\Http\Middleware\TrustHosts::class,
        \App\Http\Middleware\TrustProxies::class,
        \Illuminate\Http\Middleware\HandleCors::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        \App\Http\Middleware\CamelCase::class, // This is needed as oauth connect doesn't do Camel Case responses

        // \App\Http\Middleware\LogIpAddress::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\RequireHttps::class,
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Http\Middleware\HandleCors::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            // \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            'throttle:120,1',
            'bindings',
            \App\Http\Middleware\RequireHttps::class,
            \App\Http\Middleware\JwtCookieAuthentication::class,
            \App\Http\Middleware\CamelCase::class,
            \App\Http\Middleware\With::class,
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $middlewareAliases = [
        'auth' =>           \App\Http\Middleware\Authenticate::class,
        'auth.session' =>   \Illuminate\Session\Middleware\AuthenticateSession::class,
        'role' =>           \App\Http\Middleware\CheckRole::class,
        'auth.basic' =>     \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'bindings' =>       \Illuminate\Routing\Middleware\SubstituteBindings::class,
        'cache.headers' =>  \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' =>            \Illuminate\Auth\Middleware\Authorize::class,
        'guest' =>          \App\Http\Middleware\RedirectIfAuthenticated::class,
        'signed' =>         \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' =>       \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' =>       \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'log_ip' =>         \App\Http\Middleware\LogIpAddress::class,
        'scopes' =>         \Laravel\Passport\Http\Middleware\CheckScopes::class,
        'scope' =>          \Laravel\Passport\Http\Middleware\CheckForAnyScope::class,
        // 'mine' =>           \App\Http\Middleware\Mine::class,
    ];
}
