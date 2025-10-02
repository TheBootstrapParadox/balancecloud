<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;

use Laravel\Passport\Passport;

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
        $this->app->singleton(AccountsService::class, AccountsService::class);
        $this->app->singleton(BalanceService::class, BalanceService::class);
        // $this->app->singleton(RecurringTransactionsService::class, RecurringTransactionsService::class);
        $this->app->singleton(TransactionsService::class, TransactionsService::class);
        $this->app->singleton(TransactionNamesService::class, TransactionNamesService::class);
        $this->app->singleton(UserService::class, UserService::class);
        // $this->app->singleton(MailboxLayerService::class, MailboxLayerService::class);
    }
}
