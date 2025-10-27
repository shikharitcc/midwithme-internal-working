<?php

use Appetiser\Auth\Enums\Role;
use Appetiser\Auth\Http\Controllers\V1\AccountDeletionController;
use Appetiser\Auth\Http\Controllers\V1\AccountSettings\ChangeEmailController;
use Appetiser\Auth\Http\Controllers\V1\AccountSettings\ChangePasswordController;
use Appetiser\Auth\Http\Controllers\V1\AccountSettings\ChangePhoneNumberController;
use Appetiser\Auth\Http\Controllers\V1\AccountSettings\DeleteAccountController;
use Appetiser\Auth\Http\Controllers\V1\AccountSettings\VerificationTokenController;
use Appetiser\Auth\Http\Controllers\V1\Admin\UserAccountAccessController;
use Appetiser\Auth\Http\Controllers\V1\AuthController;
use Appetiser\Auth\Http\Controllers\V1\CheckController;
use Appetiser\Auth\Http\Controllers\V1\ForgotPasswordController;
use Appetiser\Auth\Http\Controllers\V1\OnBoardingController;
use Appetiser\Auth\Http\Controllers\V1\OneTimePasswordController;
use Appetiser\Auth\Http\Controllers\V1\ProfileAttachMediaController;
use Appetiser\Auth\Http\Controllers\V1\ProfileAvatarController;
use Appetiser\Auth\Http\Controllers\V1\ProfileController;
use Appetiser\Auth\Http\Controllers\V1\RegisterController;
use Appetiser\Auth\Http\Controllers\V1\ResetPasswordController;
use Appetiser\Auth\Http\Controllers\V1\UserAvatarController;
use Appetiser\Auth\Http\Controllers\V1\UserController;
use Appetiser\Auth\Http\Controllers\V1\VerificationController;
use Illuminate\Support\Facades\Route;

Route::apiResource('users', UserController::class)->except('store');

Route::get('users/{id}/avatar', [UserAvatarController::class, 'show'])->name('user.avatar.show');
Route::get('users/{id}/avatar/thumb', [UserAvatarController::class, 'showThumb'])->name('user.avatar.showThumb');

Route::post('users/{user}/avatar', [UserAvatarController::class, 'store'])->name('user.avatar.store');
Route::delete('users/{user}/avatar', [UserAvatarController::class, 'destroy'])->name('user.avatar.destroy');
Route::get('users/{id}/avatar', [UserAvatarController::class, 'show'])->name('user.avatar.show');
Route::get('users/{id}/avatar/thumb', [UserAvatarController::class, 'showThumb'])->name('user.avatar.showThumb');

Route::prefix('auth')
    ->group(
        function () {
            Route::post('check-email', [CheckController::class, 'checkEmail'])->name('checkEmail');
            Route::post('check-username', [CheckController::class, 'checkUsername'])->name('checkUsername');

            Route::post('login', [AuthController::class, 'login'])
                ->name('login')
                ->middleware('recaptcha');

            Route::post('logout', [AuthController::class, 'logout'])->name('logout');
            Route::get('me', [AuthController::class, 'me'])->name('me');

            Route::get('/profile', [ProfileController::class, 'index']);
            Route::match(['put', 'patch'], '/profile', [ProfileController::class, 'update']);
            Route::post('/profile/avatar', [ProfileAvatarController::class, 'store']);
            Route::post('/profile/avatar/attachMedia', ProfileAttachMediaController::class);

            Route::post('register', RegisterController::class)->name('register');
            Route::post('forgot-password', ForgotPasswordController::class)->name('forgotPassword');
            Route::post('reset-password', ResetPasswordController::class)->name('resetPassword');
            Route::post('reset-password/check', [ResetPasswordController::class, 'checkToken'])->name(
                'resetPassword.check'
            );
            Route::post('reset-password/resend', [ForgotPasswordController::class, 'resend'])->name('resetPassword.resend');

            Route::post('reset-password/get-verified-account', [ResetPasswordController::class, 'getVerifiedAccount'])
                ->name('resetPassword.get-verified-account');
            Route::post('verification/verify', [VerificationController::class, 'verify'])->name('verification.verify');
            Route::post('verification/resend', [VerificationController::class, 'resend'])->name('verification.resend');

            Route::post('otp/generate', [OneTimePasswordController::class, 'generate']);

            Route::post('onboarding/email', [OnBoardingController::class, 'email']);
            Route::post('onboarding/complete', [OnBoardingController::class, 'complete']);

            Route::post('change/email', [ChangeEmailController::class, 'change']);
            Route::post('change/email/verify', [ChangeEmailController::class, 'verify']);

            Route::post('change/phone-number', [ChangePhoneNumberController::class, 'change']);
            Route::post('change/phone-number/verify', [ChangePhoneNumberController::class, 'verify']);

            Route::post('change/password', ChangePasswordController::class);

            Route::post('account/verification-token', VerificationTokenController::class);

            Route::delete('account', DeleteAccountController::class);
            Route::post('account-deletion', [AccountDeletionController::class, 'store']);
            Route::post('account-deletion/confirm', [AccountDeletionController::class, 'confirm']);
        }
    );

Route::group(['prefix' => 'admin', 'middleware' => ['user.role:'.Role::ADMIN, 'auth']], function () {
    Route::post('users/{user}/disable', [UserAccountAccessController::class, 'blockUserAccess']);
    Route::post('users/{user}/enable', [UserAccountAccessController::class, 'grantUserAccess']);
});
