<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

use App\Services\AccountsService;
use App\Services\BalanceService;
use App\Services\TransactionsService;
use App\Services\OldCsvMigrationService;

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

        $this->app->singleton(OldCsvMigrationService::class, function($app) {
          return new OldCsvMigrationService;
        });
    }
}
