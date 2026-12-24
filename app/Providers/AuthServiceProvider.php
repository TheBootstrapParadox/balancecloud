<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;
use App\Models\Passport\Token;
use App\Models\Passport\Client;
use App\Observers\TokenObserver;
use App\Guards\CookieTokenGuard;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Guards\TokenGuard;
use Laravel\Passport\PassportUserProvider;
use League\OAuth2\Server\ResourceServer;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        // Register custom guard
        Auth::extend('cookie-passport', function ($app, $name, array $config) {
            $provider = Auth::createUserProvider($config['provider']);

            return new CookieTokenGuard(
                $provider,
                $app->make('request'),
                new TokenGuard(
                    $app->make(ResourceServer::class),
                    new PassportUserProvider($provider, $config['provider']),
                    $app->make(ClientRepository::class),
                    $app->make('encrypter'),
                    $app->make('request'),
                ),
            );
        });

        Passport::tokensCan([
            'me' => 'Utilize the REST API',
            'dashboard' => 'Access all Dashboard API resources',
            'accounts' => 'Access all Accounts',
            'users' => 'Access all Users',
            'contact-us' => "Access all Contact Us form entries",
            'whats-new' => "Read write What's New",
            '*' => 'Do pretty much anything, but this is a legacy scope',
        ]);

        Passport::useTokenModel(Token::class);
        Passport::useClientModel(Client::class);
        Passport::tokenModel()::observe(TokenObserver::class);

        Passport::tokensExpireIn(now()->add('minute', (int)config('auth.token_expirations.access_token')));
        Passport::refreshTokensExpireIn(now()->add('month', (int)config('auth.token_expirations.refresh_token')));
        // Passport::personalAccessTokensExpireIn(now()->addMonths(6));
    }
}
