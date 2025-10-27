<?php

use Appetiser\Auth\Http\Controllers\DeleteAccountController;
use Illuminate\Support\Facades\Route;

Route::get('/account-deletion', [DeleteAccountController::class, 'index'])
    ->middleware('signed')
    ->name('account-deletion');
