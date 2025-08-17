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
use App\Http\Controllers\Api\TransactionTotalsController;
use App\Http\Controllers\Api\UsersController;
use App\Http\Controllers\Api\WhatsNewController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\ChangePasswordController;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;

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

Route::prefix('/v1')->middleware(['api','log_ip'])->name('api.')->group(function () {
    Route::get('/', [ApiIndexController::class, 'index']);
    Route::get('/new', [WhatsNewController::class, 'index'])->name('whatsNew');
    Route::post('register', [RegisterController::class, 'create']);
    Route::post('authenticate', [ApiTokenController::class, 'authenticateUser']);
    Route::post('forgotpassword', [ForgotPasswordController::class, 'create']);

    // Test route to check if JwtCookieAuthentication middleware runs
    Route::get('test-middleware', function (Request $request) {
        return response()->json([
            'message' => 'Middleware test',
            'has_auth_header' => $request->hasHeader('Authorization'),
            'auth_header' => $request->header('Authorization'),
            'has_jwt_cookie' => $request->hasCookie('jwt_token'),
            'jwt_cookie_preview' => $request->cookie('jwt_token') ? substr($request->cookie('jwt_token'), 0, 50) . '...' : null,
        ]);
    });

    Route::get('adcallback',[AdController::class, 'index']);

    Route::resource('contact-us',ContactUsController::class)->only(
        ['index','store']
    );
    Route::resource('users','Api\UsersController')->only(
        ['index','store','show','update','destroy']
    );

    Route::middleware('auth:api')->group(function () {
        Route::apiResources([
            'accounts' => AccountsController::class,
            'accounttypes' => AccountTypesController::class,
            'accounts.transactions' => AccountTransactionsController::class,
            'recurring-transactions' => RecurringTransactionsController::class,
            'transaction-names' => TransactionNamesController::class,
            'transactions' => TransactionsController::class,
            'import' => ImportController::class,
            'rewards' => RewardsController::class,
            'transaction-names-merge' => TransactionNamesMergeController::class,
            'accounts.transaction-totals' => TransactionTotalsController::class,
        ]);

        Route::resource(
            'password',
            ChangePasswordController::class,
            ['only' => ['index','update']]
        );
        Route::post('multiple-transactions', [MultipleTransactionsController::class, 'storeMultiple']);
        Route::get('settings',[SettingsController::class, 'index']);
        Route::get('settings/{key}',[SettingsController::class, 'show']);
        Route::post('settings/{key}',[SettingsController::class, 'store']);
    });

    Route::middleware('auth:api')->group(function () {
        Route::get('me',[UsersController::class, 'me']);
        Route::delete('me',[UsersController::class, 'deleteMe']);
        Route::patch('me',[UsersController::class, 'updateCurrentUser']);
    });
});
// Route::fallback([ApiIndexController::class, 'index']);
