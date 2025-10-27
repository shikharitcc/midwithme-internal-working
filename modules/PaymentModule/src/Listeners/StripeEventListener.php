<?php

namespace Appetiser\Payment\Listeners;

use App\Events\ReleaseSubscriptionSchedule;
use Appetiser\Auth\Models\User;
use Laravel\Cashier\Events\WebhookReceived;

class StripeEventListener
{
    /**
     * Handle received Stripe webhooks.
     */
    public function handle(WebhookReceived $event): void
    {
        $payload = $event->payload;

        if ($payload['type'] === 'account.updated') {
            $user = User::where('stripe_connect_id', data_get($payload, 'data.object.id'))->first();

            if ($user) {
                $user->charges_enabled = data_get($payload, 'data.object.charges_enabled', false);
                $user->payouts_enabled = data_get($payload, 'data.object.payouts_enabled', false);
                $user->save();
            }
        }

        if ($payload['type'] === 'customer.subscription.updated') {
            /** @var User $user */
            $user = User::where('stripe_id', data_get($payload, 'data.object.customer'))->first();

            $subscription = $user->subscription('default');

            $scheduleId = data_get($payload, 'data.object.schedule');

            $previousPriceId = data_get($payload, 'data.previous_attributes.items.data.0.price.id');

            if (
                filled($subscription->stripe_subscription_schedule_id) &&
                filled($scheduleId) &&
                filled($previousPriceId) &&
                $subscription->stripe_price === $previousPriceId &&
                $subscription->stripe_subscription_schedule_id === $scheduleId
            ) {
                event(new ReleaseSubscriptionSchedule($user));
            }

        }
    }
}
