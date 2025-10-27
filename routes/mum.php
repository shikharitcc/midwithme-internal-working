<?php

use App\Http\Controllers\Api\V1\Mums\Chat\ChannelController;
use App\Http\Controllers\Api\V1\Mums\Chat\MessagesController;
use App\Http\Controllers\Api\V1\Mums\Chat\PairRequestController;
use App\Http\Controllers\Api\V1\Mums\ChecklistController;
use App\Http\Controllers\Api\V1\Mums\MumDetailsController;
use App\Http\Controllers\Api\V1\Mums\MumTutorialNavigationController;
use App\Http\Controllers\Api\V1\Mums\OnboardingController;
use App\Http\Controllers\Api\V1\Mums\ProfileController;
use App\Http\Controllers\Api\V1\Mums\StudentMidwifeController;
use Appetiser\Auth\Enums\Role;
use Illuminate\Support\Facades\Route;

Route::group([
    'middleware' => ['auth:api', 'role:'.Role::MUM],
    'prefix' => 'v1/mums',
    'as' => 'mums.',
], function () {

    Route::get('/me/details', [MumDetailsController::class, 'index']);

    Route::group([
        'prefix' => 'onboarding',
        'as' => 'onboarding.',
    ], function () {
        Route::post('avatar', [OnboardingController::class, 'avatar']);
        Route::post('avatar/skip', [OnboardingController::class, 'skipAvatar']);
        Route::post('avatar/attach-media', [OnboardingController::class, 'avatarAttachMedia']);
        Route::post('getting-started', [OnboardingController::class, 'gettingStarted']);
        Route::post('about', [OnboardingController::class, 'about']);
        Route::post('hospital-location', [OnboardingController::class, 'hospitalLocation']);
        Route::post('interests', [OnboardingController::class, 'interests']);
    });

    Route::group([
        'prefix' => 'profile',
        'as' => 'profile.',
    ], function () {
        Route::put('getting-started', [ProfileController::class, 'gettingStarted']);
        Route::put('about', [ProfileController::class, 'about']);
        Route::put('hospital-location', [ProfileController::class, 'hospitalLocation']);
        Route::put('interests', [ProfileController::class, 'interests']);
    });

    Route::group([
        'prefix' => 'chat',
        'as' => 'chat.',
    ], function () {
        Route::get('channels/recent', [ChannelController::class, 'recent']);
        Route::get('channels', [ChannelController::class, 'index']);
        Route::get('channels/{id}', [ChannelController::class, 'show']);
        Route::delete('channels/{channel}', [ChannelController::class, 'destroy']);

        Route::post('channels/{channel}/messages/default', [MessagesController::class, 'storeDefaultMessage']);

        Route::post('pair-request/create/{channel}', [PairRequestController::class, 'create']);
        Route::delete('pair-request/{mumPairRequest}/cancel', [PairRequestController::class, 'cancel']);
        Route::post('pair-request/{mumPairRequest}/unpair', [PairRequestController::class, 'unpair']);
        Route::delete('pair-request/{mumPairRequest}', [PairRequestController::class, 'destroy']);

        Route::post('pair-request/reset-to-pending/{mumPairRequest}', [PairRequestController::class, 'resetToPending']);
    });

    Route::group([
        'prefix' => 'student-midwives',
        'as' => 'student-midwives.',
    ], function () {
        Route::get('/', [StudentMidwifeController::class, 'index']);
        Route::get('/{user}', [StudentMidwifeController::class, 'show']);
    });

    Route::group([
        'prefix' => 'checklists',
        'as' => 'checklists.',
    ], function () {
        Route::patch('share', [ChecklistController::class, 'shareChecklist']);

        Route::get('/current-week', [ChecklistController::class, 'listPerWeek']);
        Route::get('/weeks/{week}', [ChecklistController::class, 'listPerWeek']);
        Route::get('/trimesters/{trimester}', [ChecklistController::class, 'listPerTrimester']);
        Route::patch('/{checklist}', [ChecklistController::class, 'changeStatus']);
    });

    Route::put('tutorial-navigation', MumTutorialNavigationController::class);
});
