<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\AddMultipleTransactionsController;
use App\Http\Controllers\ContactUsController;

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
Route::middleware('log_ip')->group(function() {
  Route::view('/','splash');
  Route::get('/home', 'HomeController@index')->name('home');
  
  Route::get('/contact-us', [ContactUsController::class, 'getIndex'])->name('contact-us');
  Route::post('/contact-us', [ContactUsController::class, 'postIndex']);
  
  Route::view('/privacy','privacy_policy')->name('privacy');
  Route::view('/terms','terms')->name('terms');
  
  Route::middleware(['auth'])->group(function() {
    Route::resource('multiple-transactions', 'AddMultipleTransactionsController');
  });
});

Route::prefix('dashboard')->name('dashboard.')->middleware(['auth','role:admin'])->group(function() {
  Route::get('/', 'Admin\DashboardController@index')->name('index');
  Route::prefix('resources')->group(function() {
    Route::get('/users', [ DashboardController::class, 'getAllUsers' ]);
    Route::get('/accounts', [ DashboardController::class, 'getAllAccounts' ]);
    Route::get('/transactions', [ DashboardController::class, 'getAllTransactions' ]);
  });

  Route::get('/update-balances', 'Admin\DashboardController@getActionUpdateBalances')->name('update-balances');
  Route::resource('users', 'Admin\UsersController');
  Route::resource('accounts', 'Admin\AccountsController');
  Route::resource('transactions', 'Admin\TransactionsController');
  Route::resource('contact-forms', 'Admin\ContactFormsController');
  Route::resource('whats-new', 'Admin\WhatsNewController');
});
