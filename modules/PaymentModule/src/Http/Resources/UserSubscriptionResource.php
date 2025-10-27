<?php

namespace Appetiser\Payment\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserSubscriptionResource extends JsonResource
{
    public $resource;

    public function toArray($request)
    {
        $subscription = $this->resource->subscription('default');
        if (! $subscription) {
            return null;
        }

        $subscriptionDetails = $subscription->asStripeSubscription();
        $plan = $subscriptionDetails->plan;
        $subscription['plan_nickname'] = $plan->nickname;
        $subscription['next_billing_date'] = $subscriptionDetails->current_period_end;
        $subscription['currency'] = $plan->currency;
        $subscription['amount'] = $plan->amount;
        $subscription['interval'] = $plan->interval;
        $subscription['interval_count'] = $plan->interval_count;

        return $subscription;
    }
}
