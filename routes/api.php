<?php

use Illuminate\Http\Request;

use App\Http\Controllers\AccountsController;
use App\Http\Controllers\AccountTypesController;
use App\Http\Controllers\AccountTransactionsController;
use App\Http\Controllers\ApiIndexController;
use App\Http\Controllers\AdController;
use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\RewardsController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TransactionsController;
use App\Http\Controllers\TransactionNamesController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\WhatsNewController;
use App\Http\Controllers\Auth\RegisterController;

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

Route::prefix('/v1')->middleware('api','ip')->group(function () {
    Route::get('/', [ApiIndexController::class, 'index']);
    Route::get('/new', [WhatsNewController::class, 'index'])->name('whatsNew');
    Route::post('register', [RegisterController::class, 'create']);
    Route::post('authenticate', [ApiTokenController::class, 'authenticateUser']);

    Route::get('adcallback',[AdController::class, 'index']);

    Route::resource('users',UsersController::class)->only(
      ['index','store','show','update','destroy']
    );

    Route::middleware('auth:api')->group(function () {
        // Route::resource('accounts','AccountsController');
        // Route::resource('accounts.transactions','AccountTransactionsController');
        // Route::resource('transactions','TransactionsController');
        // Route::resource('import','ImportController');

        Route::apiResources([
          'accounts' => 'AccountsController',
          'accounttypes' => 'AccountTypesController',
          'accounts.transactions' => 'AccountTransactionsController',
          'transaction-names' => 'TransactionNamesController',
          'transactions' => 'TransactionsController',
          'import' => 'ImportController',
          'rewards' => 'RewardsController',
        ]);

        Route::get('settings',[SettingsController::class, 'index']);
        Route::get('settings/{key}',[SettingsController::class, 'show']);
        Route::post('settings/{key}',[SettingsController::class, 'store']);
    });

    Route::get('me',[UsersController::class, 'me']);
    Route::patch('me',[UsersController::class, 'updateCurrentUser']);
});

Route::fallback([HomeController::class, 'apiGetIndex']);
