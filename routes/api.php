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
    Route::post('authenticate', 'ApiTokenController@authenticateUser');

    Route::resource('users','UsersController')->only(
      ['index','store','show','update','destroy']
    );

    Route::middleware('auth:api')->group(function () {
        Route::resource('accounts','AccountsController')->middleware('mine');
        Route::resource('accounts/{accountId}/transactions','AccountTransactionsController');
        Route::resource('transactions','TransactionsController')->middleware('mine');
    });


    Route::get('me','UsersController@me');
});

Route::fallback(function() {
    return ["Thank you for using Balance!"];
});
