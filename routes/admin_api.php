<?php

use Illuminate\Http\Request;

use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\AccountsController;
// use App\Http\Controllers\Api\Admin\AccountTypesController;
// use App\Http\Controllers\Api\Admin\AccountTransactionsController;
// use App\Http\Controllers\Api\Admin\ApiIndexController;
// use App\Http\Controllers\Api\Admin\AdController;
// use App\Http\Controllers\Api\Admin\ApiTokenController;
use App\Http\Controllers\Api\Admin\ContactUsController;
// use App\Http\Controllers\Api\Admin\ImportController;
// use App\Http\Controllers\Api\Admin\MultipleTransactionsController;
// use App\Http\Controllers\Api\Admin\RewardsController;
// use App\Http\Controllers\Api\Admin\SettingsController;
use App\Http\Controllers\Api\Admin\TransactionsController;
// use App\Http\Controllers\Api\Admin\TransactionNamesController;
use App\Http\Controllers\Api\Admin\UsersController;
use App\Http\Controllers\Api\Admin\WhatsNewController;
// use App\Http\Controllers\Api\Admin\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('/v1')
    ->middleware('log_ip')
    ->group(function () {
        Route::middleware('auth:api')->group(function () {
            Route::name('api.admin.')
                ->prefix('admin')
                ->middleware(['scope:dashboard'])
                ->group(function() {
                    Route::prefix('dashboard')->group(function() {
                        Route::get('counts', [DashboardController::class, 'getMainCounts'])->middleware(['scope:dashboard']);
                        Route::get('newusersbymonth', [DashboardController::class, 'getNewUsersByMonth'])->middleware(['scope:dashboard']);
                        Route::get('transactionsbymonth', [DashboardController::class, 'getTransactionsByMonth'])->middleware(['scope:dashboard']);
                        Route::get('transactionsbyday', [DashboardController::class, 'getTransactionsByDay'])->middleware(['scope:dashboard']);
                        Route::get('dailyusers', [DashboardController::class, 'getDailyUsers'])->middleware(['scope:dashboard']);
                        Route::get('accountsperuser', [DashboardController::class, 'getAccountsPerUser'])->middleware(['scope:dashboard']);
                        Route::get('transactionsbytype', [DashboardController::class, 'getTransactionsByType'])->middleware(['scope:dashboard']);
                    });

                    Route::resource('accounts', AccountsController::class)->middleware(['scope:dashboard']);
                    Route::resource('contact-us', ContactUsController::class)->middleware(['scope:dashboard,contact-us']);
                    Route::resource('transactions', TransactionsController::class)->middleware(['scope:dashboard']);
                    Route::resource('users', UsersController::class)->middleware(['scope:dashboard,users']);
                    Route::resource('whatsnew', WhatsNewController::class)->middleware(['scope:dashboard,whats-new']);
                });
            });
        });
