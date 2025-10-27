<?php

use Appetiser\Payment\Http\Controllers\V1\Auth\EphemeralKeyController;
use Appetiser\Payment\Http\Controllers\V1\Connect\AccountController;
use Appetiser\Payment\Http\Controllers\V1\Connect\AccountLinkController;
use Appetiser\Payment\Http\Controllers\V1\Connect\ExternalAccountController;
use Appetiser\Payment\Http\Controllers\V1\Connect\FileController;
use Appetiser\Payment\Http\Controllers\V1\Connect\StripeConnectController;
use Appetiser\Payment\Http\Controllers\V1\IncompleteSubscriptionController;
use Appetiser\Payment\Http\Controllers\V1\PaymentMethodController;
use Appetiser\Payment\Http\Controllers\V1\StripeSubscriptionController;
use Illuminate\Support\Facades\Route;
use Laravel\Cashier\Http\Controllers\WebhookController;

Route::group(['prefix' => 'auth'], function () {
    Route::post('payment-methods/{cardId}/default', [PaymentMethodController::class, 'markAsDefault']);
    Route::apiResource('payment-methods', PaymentMethodController::class)->except(['update']);
    Route::post('subscribe', [PaymentMethodController::class, 'subscribe'])->name('payment-method.subscribe');

    Route::post('ephemeral-key', EphemeralKeyController::class);

    Route::group(['prefix' => 'connect'], function () {
        Route::apiResource('account', AccountController::class)
            ->only('index', 'store');

        Route::delete('account', [AccountController::class, 'destroy'])->name('account.delete');
        Route::post('file-upload', FileController::class)->name('file-upload');
        Route::post('account-links', AccountLinkController::class)->name('account_link');
        Route::apiResource('external-accounts', ExternalAccountController::class);

        Route::group(['prefix' => 'stripe'], function () {
            Route::post('account', [StripeConnectController::class, 'create'])->name('stripe.connect.account');
            Route::post('topup', [StripeConnectController::class, 'topup'])->name('stripe.connect.topup');
            Route::post('payout', [StripeConnectController::class, 'payout'])->name('stripe.connect.payout');
        });
    });
});

Route::group(['prefix' => 'stripe/subscription'], function () {
    Route::get('plans', [StripeSubscriptionController::class, 'getPlans'])->name('stripe.subscription.plans');
    Route::get('plans/{plan_id}', [StripeSubscriptionController::class, 'showPlan'])->name('stripe.subscription.show.plan');
    Route::post('subscribe', [StripeSubscriptionController::class, 'subscribe'])->name('stripe.subscription.subscribe');

    Route::get('current', [StripeSubscriptionController::class, 'getCurrentSubscription'])->name('current');
    Route::post('checkout', [StripeSubscriptionController::class, 'checkout'])->name('stripe.subscription.checkout');
    Route::post('switch-plan', [StripeSubscriptionController::class, 'switchPlan'])->name('stripe.subscription.switchPlan');
    Route::post('switch-plan/cancel', [StripeSubscriptionController::class, 'cancelSwitchedPlan'])->name('stripe.subscription.cancelSwitchedPlan');
    Route::post('billing-portal', [StripeSubscriptionController::class, 'billingPortal'])->name('stripe.subscription.billingPortal');
    Route::post('cancel', [StripeSubscriptionController::class, 'cancelSubscription'])->name('cancel');
    Route::post('resume', [StripeSubscriptionController::class, 'resumeSubscription'])->name('resume');

    Route::post('incomplete/pay', [IncompleteSubscriptionController::class, 'pay'])->name('stripe.subscription.incomplete.pay');
    Route::post('incomplete/cancel', [IncompleteSubscriptionController::class, 'cancel'])->name('stripe.subscription.incomplete.cancel');
});

Route::group(['prefix' => 'stripe'], function () {
    Route::post('webhook', [WebhookController::class, 'handleWebhook']);
});
