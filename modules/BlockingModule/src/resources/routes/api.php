<?php

use Appetiser\Blocking\Http\Controllers\V1\BlockController;
use Appetiser\Blocking\Http\Controllers\V1\BlockedListController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')
    ->group(function () {
        Route::post('block', [BlockController::class, 'block'])->name('block');
        Route::post('unblock', [BlockController::class, 'unblock'])->name('unblock');
        Route::get('blocked', BlockedListController::class)->name('blocked');
    });
