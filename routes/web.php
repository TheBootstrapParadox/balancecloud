<?php

use App\Http\Controllers\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();
Route::view('/','splash');
Route::view('/privacy','privacy_policy')->name('privacy');
Route::view('/terms','terms')->name('terms');
Route::get('/home', 'HomeController@index')->name('home');
Route::prefix('dashboard')->middleware(['auth','role:admin'])->group(function() {
  Route::get('/', [DashboardController::class,'index']);
});
