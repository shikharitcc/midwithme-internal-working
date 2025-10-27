<?php

use App\Http\Controllers\Api\V1\StudentMidwife\Chat\ChannelController;
use App\Http\Controllers\Api\V1\StudentMidwife\Chat\PairRequestController;
use App\Http\Controllers\Api\V1\StudentMidwife\ChecklistController;
use App\Http\Controllers\Api\V1\StudentMidwife\Mums\MumController;
use App\Http\Controllers\Api\V1\StudentMidwife\Onboarding\AboutController;
use App\Http\Controllers\Api\V1\StudentMidwife\Onboarding\HospitalsAndLocationController;
use App\Http\Controllers\Api\V1\StudentMidwife\Onboarding\InterestController;
use App\Http\Controllers\Api\V1\StudentMidwife\Onboarding\PersonalInformationController;
use App\Http\Controllers\Api\V1\StudentMidwife\Onboarding\ProfileAvatarController;
use App\Http\Controllers\Api\V1\StudentMidwife\PairedController;
use App\Http\Controllers\Api\V1\StudentMidwife\Profile\AboutController as ProfileAboutController;
use App\Http\Controllers\Api\V1\StudentMidwife\Profile\HospitalsAndLocationController as ProfileHospitalsAndLocationController;
use App\Http\Controllers\Api\V1\StudentMidwife\Profile\InterestController as ProfileInterestController;
use App\Http\Controllers\Api\V1\StudentMidwife\Profile\PersonalInformationController as ProfilePersonalInformationController;
use App\Http\Controllers\Api\V1\StudentMidwife\StudentMidwifeDetailsController;
use App\Http\Controllers\Api\V1\StudentMidwife\StudentMidwifeTutorialNavigationController;
use Appetiser\Auth\Enums\Role;
use Illuminate\Support\Facades\Route;

Route::group([
    'middleware' => ['auth:api', 'role:'.Role::STUDENT_MIDWIFE],
    'prefix' => 'v1/student-midwives',
    'as' => 'student-midwives.',
], function () {

    Route::get('/me/details', [StudentMidwifeDetailsController::class, 'index']);

    Route::group([
        'prefix' => 'onboarding',
        'as' => 'onboarding.',
    ], function () {
        Route::post('/profile/avatar', ProfileAvatarController::class);
        Route::post('/profile/avatar/attach-media', [ProfileAvatarController::class, 'attachMedia']);
        Route::post('/personal', PersonalInformationController::class);
        Route::post('/hospitals-and-location', HospitalsAndLocationController::class);
        Route::post('/about', AboutController::class);
        Route::post('/interests', InterestController::class);
    });

    Route::group([
        'prefix' => 'profile',
        'as' => 'profile.',
    ], function () {
        Route::patch('/personal', ProfilePersonalInformationController::class);
        Route::patch('/hospitals-and-location', ProfileHospitalsAndLocationController::class);
        Route::patch('/about', ProfileAboutController::class);
        Route::patch('/interests', ProfileInterestController::class);
    });

    Route::group([
        'prefix' => 'chat',
        'as' => 'chat.',
    ], function () {
        Route::get('channels', [ChannelController::class, 'index']);
        Route::get('channels/{id}', [ChannelController::class, 'show']);

        Route::post('pair-request/{mumPairRequest}/accept', [PairRequestController::class, 'accept']);
        Route::delete('pair-request/{mumPairRequest}/decline', [PairRequestController::class, 'decline']);
        Route::post('pair-request/{mumPairRequest}/unpair', [PairRequestController::class, 'unpair']);
    });

    Route::group([
        'prefix' => 'mums',
        'as' => 'mums.',
    ], function () {
        Route::get('paired', PairedController::class);
        Route::get('/{id}', [MumController::class, 'show']);
        Route::get('/{mum}/checklists/trimesters/{trimester}', [ChecklistController::class, 'mumChecklist']);
    });

    Route::put('tutorial-navigation', StudentMidwifeTutorialNavigationController::class);
});
