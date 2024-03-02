<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;
use App\Models\Passport\Token;
use App\Models\Passport\Client;
use App\Observers\TokenObserver;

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
        $this->registerPolicies();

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

        Passport::routes();
        Passport::tokensExpireIn(now()->addMinutes(config('auth.token_expirations.access_token')));
        Passport::refreshTokensExpireIn(now()->addMonths(config('auth.token_expirations.refresh_token')));
        // Passport::personalAccessTokensExpireIn(now()->addMonths(6));
    }
}
