<?php

use Illuminate\Http\Request;

use App\Http\Controllers\Api\AccountsController;
use App\Http\Controllers\Api\AccountTypesController;
use App\Http\Controllers\Api\AccountTransactionsController;
use App\Http\Controllers\Api\ApiIndexController;
use App\Http\Controllers\Api\AdController;
use App\Http\Controllers\Api\ApiTokenController;
use App\Http\Controllers\Api\ImportController;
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
          'accounts' => 'Api\AccountsController',
          'accounttypes' => 'Api\AccountTypesController',
          'accounts.transactions' => 'Api\AccountTransactionsController',
          'transaction-names' => 'Api\TransactionNamesController',
          'transactions' => 'Api\TransactionsController',
          'import' => 'Api\ImportController',
          'rewards' => 'Api\RewardsController',
          'contact-us' => 'Api\ContactUsController',
        ]);

        Route::get('mailme', function(Request $request) {
          $user = $request->user();
          event(new App\Events\LoggedIn($user));
          return $user;
          // Mail::to($user)->send(new App\Mail\NewUser($user));
          // return $user;
        });

        Route::get('settings',[SettingsController::class, 'index']);
        Route::get('settings/{key}',[SettingsController::class, 'show']);
        Route::post('settings/{key}',[SettingsController::class, 'store']);
    });

    Route::get('me',[UsersController::class, 'me']);
    Route::patch('me',[UsersController::class, 'updateCurrentUser']);
});

Route::fallback([HomeController::class, 'apiGetIndex']);
