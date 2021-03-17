<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;

use AccountsService;
use BalanceService;
use TransactionsService;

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

        Blade::if('role', function ($role_name) {
          $user = auth()->user();
          if ($user) {
            return auth()->user()->hasRole($role_name);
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
        $this->app->singleton(AccountsService::class, function($app) {
          return new AccountsService;
        });

        $this->app->singleton(BalanceService::class, function($app) {
          return new BalanceService;
        });

        $this->app->singleton(TransactionsService::class, function($app) {
          return new TransactionsService;
        });
    }
}
