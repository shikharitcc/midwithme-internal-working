<?php

use Appetiser\AppSettings\Http\Controllers\Admin\AppVersionController;
use Appetiser\AppSettings\Http\Controllers\Admin\Settings\DigitalDistributionController;
use Appetiser\AppSettings\Http\Controllers\Admin\Settings\PageSettingsController;
use Appetiser\AppSettings\Http\Controllers\AppVersionCheckController;
use Appetiser\AppSettings\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;

Route::get('app/version-check', AppVersionCheckController::class)
    ->name('version-check');

Route::get('pages/{pageType}', PagesController::class)
    ->name('pages.show');

Route::group(['prefix' => 'admin'], function () {
    Route::apiResource('app/version-control', AppVersionController::class)->except(['show']);

    Route::group(['prefix' => 'settings', 'namespace' => 'Settings'], function () {
        Route::get('digital-distribution', [DigitalDistributionController::class, 'index'])
            ->name('digital-distribution.index');
        Route::post('digital-distribution', [DigitalDistributionController::class, 'store'])
            ->name('digital-distribution.store');

        Route::post('pages', [PageSettingsController::class, 'store'])
            ->name('admin.pages.store');
        Route::get('pages/{pageType}', [PageSettingsController::class, 'show'])
            ->name('admin.pages.show');
        Route::get('pages', [PageSettingsController::class, 'index'])
            ->name('admin.pages.index');
    });
});
