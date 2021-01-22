<?php

use Illuminate\Http\Request;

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
    Route::get('/','ApiIndexController@index');
    Route::get('/new', 'WhatsNewController@index')->name('whatsNew');
    Route::post('register', 'Auth\RegisterController@create');
    Route::post('authenticate', 'ApiTokenController@authenticateUser');

    Route::get('adcallback','AdController@index');

    Route::resource('users','UsersController')->only(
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

        Route::get('settings','SettingsController@index');
        Route::get('settings/{key}','SettingsController@show');
        Route::post('settings/{key}','SettingsController@store');
    });

    Route::get('me','UsersController@me');
    Route::patch('me','UsersController@updateCurrentUser');
});

Route::fallback('HomeController@apiGetIndex');
