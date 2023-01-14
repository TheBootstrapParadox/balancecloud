<?php

use Illuminate\Http\Request;

use App\Http\Controllers\Api\AccountsController;
use App\Http\Controllers\Api\AccountTypesController;
use App\Http\Controllers\Api\AccountTransactionsController;
use App\Http\Controllers\Api\ApiIndexController;
use App\Http\Controllers\Api\AdController;
use App\Http\Controllers\Api\ApiTokenController;
use App\Http\Controllers\Api\ContactUsController;
use App\Http\Controllers\Api\ImportController;
use App\Http\Controllers\Api\MultipleTransactionsController;
use App\Http\Controllers\Api\RewardsController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\TransactionsController;
use App\Http\Controllers\Api\TransactionNamesController;
use App\Http\Controllers\Api\UsersController;
use App\Http\Controllers\Api\WhatsNewController;
use App\Http\Controllers\Api\Auth\RegisterController;

// use Mail;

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

Route::prefix('/v1')->middleware('api')->middleware('log_ip')->group(function () {
    Route::get('/', [ApiIndexController::class, 'index']);
    Route::get('/new', [WhatsNewController::class, 'index'])->name('whatsNew');
    Route::post('register', [RegisterController::class, 'create']);
    Route::post('authenticate', [ApiTokenController::class, 'authenticateUser']);

    Route::get('adcallback',[AdController::class, 'index']);

    Route::resource('contact-us','Api\ContactUsController')->only(
        ['index','store']
    );
    Route::resource('users','Api\UsersController')->only(
        ['index','store','show','update','destroy']
    );

    Route::middleware('auth:api')->group(function () {
        Route::apiResources([
            'accounts' => 'Api\AccountsController',
            'accounttypes' => 'Api\AccountTypesController',
            'accounts.transactions' => 'Api\AccountTransactionsController',
            'recurring-transactions' => 'Api\RecurringTransactionsController',
            'transaction-names' => 'Api\TransactionNamesController',
            'transactions' => 'Api\TransactionsController',
            'import' => 'Api\ImportController',
            'rewards' => 'Api\RewardsController',
            'transaction-names-merge' => 'Api\TransactionNamesMergeController',
            'accounts.transaction-totals' => 'Api\TransactionTotalsController',
        ]);

        Route::post('multiple-transactions', [MultipleTransactionsController::class, 'storeMultiple']);
        Route::get('settings',[SettingsController::class, 'index']);
        Route::get('settings/{key}',[SettingsController::class, 'show']);
        Route::post('settings/{key}',[SettingsController::class, 'store']);
    });

    Route::get('me',[UsersController::class, 'me']);
    Route::delete('me',[UsersController::class, 'deleteMe']);
    Route::patch('me',[UsersController::class, 'updateCurrentUser']);
});
// Route::fallback([ApiIndexController::class, 'index']);
