<?php

namespace Appetiser\Payment\Support\Subscription\SubscriptionSchedule\Item;

use Stripe\Plan as StripePlan;

class Plan
{
    protected StripePlan $plan;

    public function __construct(StripePlan $plan)
    {
        $this->plan = $plan;
    }

    public function getId(): string
    {
        return $this->plan->id;
    }

    public function getActive(): bool
    {
        return $this->plan->active;
    }

    public function getAmount(): int
    {
        return $this->plan->amount;
    }

    public function getAmountDecimal(): string
    {
        return $this->plan->amount_decimal;
    }

    public function getCurrency(): string
    {
        return $this->plan->currency;
    }

    public function getInterval(): string
    {
        return $this->plan->interval;
    }

    public function getIntervalCount(): int
    {
        return $this->plan->interval_count;
    }

    public function getProduct(): string
    {
        return $this->plan->product;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'active' => $this->getActive(),
            'amount' => $this->getAmount(),
            'amount_decimal' => $this->getAmountDecimal(),
            'currency' => $this->getCurrency(),
            'interval' => $this->getInterval(),
            'interval_count' => $this->getIntervalCount(),
            'product' => $this->getProduct(),
        ];
    }
}
