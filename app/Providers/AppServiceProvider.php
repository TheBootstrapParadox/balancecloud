<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use Laravel\Passport\Passport;
use Laravel\Passport\Http\Controllers\AccessTokenController as PassportAccessTokenController;
use App\Http\Controllers\Auth\AccessTokenController;

use AccountsService;
use BalanceService;
use TransactionsService;
use TransactionNamesService;
use UserService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        Passport::enablePasswordGrant();
        // Existing clients have integer ids; changing them would end every session.
        Passport::$clientUuids = false;
        Passport::$deviceCodeGrantEnabled = false;
        // BAL-41: /auth/login is open to a public client, so it is throttled per IP and per username.
        RateLimiter::for('auth-login', function (Request $request) {
            $username = is_string($request->input('username')) ? Str::lower($request->input('username')) : '';

            return [
                Limit::perMinute(60)->by('auth-login-ip|'.$request->ip()),
                Limit::perMinute(10)->by('auth-login|'.$request->ip().'|'.$username),
            ];
        });
        Blade::if('role', function ($role_name) {
          $user = auth()->user();
          if ($user) {
            return $user->hasRole($role_name);
          } else {
            return false;
          }
        });
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(PassportAccessTokenController::class, AccessTokenController::class);
        $this->app->singleton(AccountsService::class, AccountsService::class);
        $this->app->singleton(BalanceService::class, BalanceService::class);
        // $this->app->singleton(RecurringTransactionsService::class, RecurringTransactionsService::class);
        $this->app->singleton(TransactionsService::class, TransactionsService::class);
        $this->app->singleton(TransactionNamesService::class, TransactionNamesService::class);
        $this->app->singleton(UserService::class, UserService::class);
        // $this->app->singleton(MailboxLayerService::class, MailboxLayerService::class);
    }
}
