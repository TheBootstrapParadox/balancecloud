<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AddMultipleTransactionsController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\OAuthController;
use App\Http\Middleware\PreventCookieRequestForgery;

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

// Custom OAuth routes that handle cookies (different endpoints to avoid conflicts)
Route::post('/auth/login', [OAuthController::class, 'token']);
// Sign-out revokes the token that made the request; the path segment is ignored (BAL-44 keeps the old path
// for existing clients, but the admin dashboard no longer puts the token in the URL).
Route::delete('/auth/tokens', [OAuthController::class, 'revokeToken'])->middleware(PreventCookieRequestForgery::class);
Route::delete('/auth/tokens/{token}', [OAuthController::class, 'revokeToken'])->middleware(PreventCookieRequestForgery::class);

Auth::routes();
Route::middleware('log_ip')->group(function() {
  Route::view('/','splash');
  Route::get('/home', [HomeController::class, 'index'])->name('home');
  Route::get('/yourpasswordhasbeenreset', [HomeController::class, 'yourPasswordHasBeenReset']);

  Route::get('/contact-us', [ContactUsController::class, 'getIndex'])->name('contact-us');
  Route::post('/contact-us', [ContactUsController::class, 'postIndex']);

  Route::view('/privacy','privacy_policy')->name('privacy');
  Route::view('/terms','terms')->name('terms');

  Route::middleware(['auth'])->group(function() {
    Route::resource('multiple-transactions', 'AddMultipleTransactionsController');
  });
});

Route::prefix('dashboard')->name('dashboard.')->group(function() {
  Route::get('/', 'Admin\DashboardController@index')->name('index');
});
