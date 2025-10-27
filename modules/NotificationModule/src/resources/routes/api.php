<?php

use Appetiser\Notification\Http\Controllers\V1\Admin\NotificationController as AdminNotificationController;
use Appetiser\Notification\Http\Controllers\V1\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('notifications', [NotificationController::class, 'index'])->name('index');
Route::put('notifications', [NotificationController::class, 'update'])->name('update');
Route::put('notifications/read', [NotificationController::class, 'read'])->name('read');
Route::put('notifications/read-all', [NotificationController::class, 'readAll'])->name('readAll');

Route::prefix('admin')
    ->group(function () {
        Route::get('notifications', [AdminNotificationController::class, 'index'])->name('admin.index');
    });
