<?php

namespace Appetiser\Auth\Models\Traits;

use App\Enums\StripeCheckoutStatus;
use App\Exceptions\ExistingSubscriptionSchedulePriceError;
use Appetiser\Auth\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Subscription;
use Stripe\SubscriptionSchedule;

trait InteractsWithSubscription
{
    public function currentSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function activeSubscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class)->active();
    }

    public function switchSubscriptionUsingBillingPortal(string $successUrl, string $cancelUrl, string $priceId)
    {
        /** @var User $user */
        $user = $this;

        $stripeClient = Cashier::stripe();

        $stripeCustomer = $user->createOrGetStripeCustomer();

        return $stripeClient->billingPortal->sessions->create([
            'customer' => $stripeCustomer->id,
            'return_url' => $cancelUrl,
            'flow_data' => [
                'after_completion' => [
                    'redirect' => [
                        'return_url' => $successUrl,
                    ],
                    'type' => 'redirect',
                ],
                'type' => 'subscription_update_confirm',
                'subscription_update_confirm' => [
                    'subscription' => $user->subscription('default')->stripe_id,
                    'items' => [
                        [
                            'id' => $user->subscription('default')->items->first()->stripe_id,
                            'price' => $priceId,
                            'quantity' => 1,
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function switchPlanUsingSubscriptionSchedule(string $priceId): SubscriptionSchedule
    {
        /** @var User $user */
        $user = $this;

        $scheduleResponse = DB::transaction(function () use ($user, $priceId) {
            $subscription = $user->subscription('default');

            $stripeClient = Cashier::stripe();

            if (! $subscription->stripe_subscription_schedule_id) {
                $schedule = $stripeClient->subscriptionSchedules->create([
                    'from_subscription' => $subscription->stripe_id,
                ]);

                $subscription->update([
                    'stripe_subscription_schedule_id' => $schedule->id,
                ]);
            } else {
                $schedule = $stripeClient->subscriptionSchedules->retrieve($subscription->stripe_subscription_schedule_id);

                if ($schedule->phases[1]->items[0]->price === $priceId) {
                    throw new ExistingSubscriptionSchedulePriceError('This is already selected as your next subscription plan.');
                }
            }

            $scheduleResponse = $stripeClient->subscriptionSchedules->update(
                $schedule->id,
                [
                    'phases' => [
                        [
                            'items' => [
                                [
                                    'price' => $schedule->phases[0]->items[0]->price,
                                    'quantity' => $schedule->phases[0]->items[0]->quantity,
                                ],
                            ],
                            'start_date' => $schedule->phases[0]->start_date,
                            'end_date' => $schedule->phases[0]->end_date,
                        ],
                        [
                            'items' => [
                                [
                                    'price' => $priceId,
                                    'quantity' => 1,
                                ],
                            ],
                            'iterations' => 1,
                        ],
                    ],
                ]
            );

            return $scheduleResponse;
        });

        return $scheduleResponse;
    }

    public function releaseSubscriptionSchedule(): void
    {
        /** @var User $user */
        $user = $this;

        DB::transaction(function () use ($user) {
            $userSubscription = $user->subscription('default');

            $stripeClient = Cashier::stripe();

            $subscriptionSchedule = $stripeClient->subscriptionSchedules->retrieve($userSubscription->stripe_subscription_schedule_id);

            $subscriptionSchedule->release();

            $userSubscription->update([
                'stripe_subscription_schedule_id' => null,
            ]);
        });
    }

    public function expireIncompleteSubscription(): void
    {
        /** @var User $user */
        $user = $this;

        DB::transaction(function () use ($user) {
            $stripeClient = Cashier::stripe();
    
            $checkoutSessions = $stripeClient->checkout->sessions->all([
                'limit' => 3,
                'customer' => $user->stripe_id,
                'status' => StripeCheckoutStatus::OPEN,
            ]);
            
            if (count($checkoutSessions->data)) {
                foreach ($checkoutSessions->data as $checkoutSession) {
                    $stripeClient->checkout->sessions->expire($checkoutSession->id);
                }
            }
        });
    }
}
