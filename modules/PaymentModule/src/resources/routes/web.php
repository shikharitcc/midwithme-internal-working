<?php

use Appetiser\Payment\Http\Controllers\V1\Connect\StripeConnectController;
use Illuminate\Support\Facades\Route;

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

Route::group(['middleware' => 'signed', 'prefix' => '/stripe/account'], function () {
    Route::get('/return', [StripeConnectController::class, 'handleReturn'])->name('stripe.account.return');
    Route::get('/refresh', [StripeConnectController::class, 'handleRefresh'])->name('stripe.account.refresh');
    Route::get('/login', [StripeConnectController::class, 'login'])->name('stripe.account.login');
});
