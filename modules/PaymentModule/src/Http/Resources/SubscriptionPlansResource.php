<?php

namespace Appetiser\Payment\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionPlansResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->product_name,
            'object' => $this->plan,
            'active' => $this->active,
            'aggregate_usage' => $this->aggregate_usage,
            'amount' => floatval($this->amount / 100),
            'amount_decimal' => floatval($this->amount_decimal / 100),
            'billing_scheme' => $this->billing_scheme,
            'currency' => $this->currency,
            'interval' => $this->interval,
            'coupons' => $this->coupons,
            'interval_count' => $this->interval_count,
            'livemode' => $this->livemode,
            'metadata' => $this->metadata,
            'product' => $this->product,
            'tiers_mode' => $this->tiers_mode,
            'trial_period_days' => $this->trial_period_days,
            'usage_type' => $this->usage,
        ];
    }
}
