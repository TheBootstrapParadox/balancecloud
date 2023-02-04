<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;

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
            'user' => 'Utilize the REST API',
            'dashboard' => 'Access all Dashboard API resources',
            'accounts' => 'Accounts access',
            'users' => 'Users access',
            'contact-us' => "Contact Us forms access",
            'whats-new' => "What's New access",
        ]);

        Passport::setDefaultScope([
            'user',
        ]);

        Passport::routes();
        Passport::tokensExpireIn(now()->addMinutes(5));
        Passport::refreshTokensExpireIn(now()->addMonths(1));
        // Passport::personalAccessTokensExpireIn(now()->addMonths(6));
    }
}
