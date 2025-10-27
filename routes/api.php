<?php

use App\Http\Controllers\Api\V1\ArticleController;
use App\Http\Controllers\Api\V1\AvatarS3UploadSignedUrlController;
use App\Http\Controllers\Api\V1\HospitalController;
use App\Http\Controllers\Api\V1\InterestController;
use App\Http\Controllers\Api\V1\Mums\QualifyController;
use App\Http\Controllers\Api\V1\Mums\WaitlistController;
use App\Http\Controllers\Api\V1\UserActivityController;
use App\Http\Controllers\Api\V1\UserNotificationSettingController;
use App\Http\Controllers\ContactSubmissionController;
use App\Http\Controllers\HelpCentreController;
use Illuminate\Support\Facades\Route;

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

Route::prefix('v1')
    ->name('api.v1.')
    ->group(function () {
        Route::get('hospitals', HospitalController::class)->name('hospitals');
        Route::get('interests', InterestController::class)->name('interests');
        Route::post('qualify-mums', QualifyController::class);
        Route::post('join-waitlist-as-mum', action: WaitlistController::class)->middleware('recaptcha')->name('waitlist');
        Route::post('contact-submission', ContactSubmissionController::class)->middleware('recaptcha')->name('contact-submission');

        Route::group(['middleware' => 'auth:api'], function () {

            // New route to update last login timestamp
            Route::post('update-activity', [UserActivityController::class, 'updateLastLogin'])->name('update-activity');

            Route::post('help-centre', HelpCentreController::class)->middleware('recaptcha')->name('help-centre');
            Route::get('/articles', ArticleController::class)->name('articles');
            Route::post('avatar/s3-upload-signed-url/generate', [AvatarS3UploadSignedUrlController::class, 'generate']);

            Route::group([
                'prefix' => 'notification-settings',
                'as' => 'notification-settings.',
            ], function () {
                Route::get('/', [UserNotificationSettingController::class, 'index']);
                Route::put('/{userNotificationSetting}', [UserNotificationSettingController::class, 'update']);
            });
        });
    });
