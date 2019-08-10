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
    Route::post('authenticate', 'ApitokenController@authenticateUser');

    Route::middleware('auth:api')->group(function() {
        Route::resource('users','UsersController')->only(
          ['index','store','update','destroy']
        );
        Route::get('me','UsersController@me');
    });
});

Route::fallback(function() {
    return response()
        ->json("Thank you for using Balance!");
});
