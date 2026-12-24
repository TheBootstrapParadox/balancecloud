<?php

use Illuminate\Http\Request;

use App\Http\Controllers\Api\UsersController as MeController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\AccountsController;
// use App\Http\Controllers\Api\Admin\AccountTypesController;
// use App\Http\Controllers\Api\Admin\AccountTransactionsController;
// use App\Http\Controllers\Api\Admin\ApiIndexController;
use App\Http\Controllers\Api\Admin\ContactUsController;
// use App\Http\Controllers\Api\Admin\ImportController;
// use App\Http\Controllers\Api\Admin\MultipleTransactionsController;
// use App\Http\Controllers\Api\Admin\RewardsController;
// use App\Http\Controllers\Api\Admin\SettingsController;
use App\Http\Controllers\Api\Admin\TransactionsController;
use App\Http\Controllers\Api\Admin\TransactionNamesController;
use App\Http\Controllers\Api\Admin\UsersController;
use App\Http\Controllers\Api\Admin\WhatsNewController;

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
    ->name('api.admin.')
    ->middleware(['auth:api', 'scope:dashboard', 'role:admin', 'log_ip'])
    ->group(function () {
        Route::prefix('dashboard')->group(function () {
            Route::get('counts', [DashboardController::class, 'getMainCounts']);
            Route::get('newusersbymonth', [DashboardController::class, 'getNewUsersByMonth']);
            Route::get('transactionsbymonth', [DashboardController::class, 'getTransactionsByMonth']);
            Route::get('transactionsbyday', [DashboardController::class, 'getTransactionsByDay']);
            Route::get('dailyusers', [DashboardController::class, 'getDailyUsers']);
            Route::get('accountsperuser', [DashboardController::class, 'getAccountsPerUser']);
            Route::get('transactionsbytype', [DashboardController::class, 'getTransactionsByType']);
        });

        Route::get('me', [MeController::class, 'me']);

        Route::resource('accounts', AccountsController::class);
        Route::get('accounts/{account}/transactions', [AccountsController::class, 'transactions']);
        Route::resource('contact-us', ContactUsController::class);
        Route::resource('transactions', TransactionsController::class);
        Route::resource('transaction-names', TransactionNamesController::class)->only(['show', 'update']);
        Route::resource('users', UsersController::class)->except(['create', 'store']);
        Route::resource('whatsnew', WhatsNewController::class);
    });
