<?php

namespace Appetiser\Payment\Support\Subscription;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;
use JsonSerializable;
use Stripe\Subscription;

class SubscriptionObject implements Arrayable, JsonSerializable
{
    protected Subscription $subscription;

    public function __construct(Subscription $subscription)
    {
        $this->subscription = $subscription;
    }

    public function getId(): string
    {
        return $this->subscription->id;
    }

    public function getStatus(): string
    {
        return $this->subscription->status;
    }

    public function getIsActive(): bool
    {
        return $this->subscription->status === 'active';
    }

    public function getIsExpired(): bool
    {
        return $this->subscription->status !== 'active' && $this->subscription->cancelled_at;
    }

    public function getTrialEnd(): ?Carbon
    {
        return $this->subscription->trial_end ? Carbon::createFromTimestamp($this->subscription->trial_end) : null;
    }

    public function getCancelledAt(): ?Carbon
    {
        return $this->subscription->canceled_at ? Carbon::createFromTimestamp($this->subscription->canceled_at) : null;
    }

    public function getCancelAt(): ?Carbon
    {
        return $this->subscription->cancel_at ? Carbon::createFromTimestamp($this->subscription->cancel_at) : null;
    }

    public function getNextBillingDate(): Carbon
    {
        return Carbon::createFromTimestamp($this->subscription->current_period_end);
    }

    public function latestBilledAmount(): int
    {
        return (int) $this->subscription->latest_invoice->amount_paid;
    }

    public function latestBilledCurrency(): string
    {
        return $this->subscription->latest_invoice->currency;
    }

    public function latestBilledDate(): Carbon
    {
        return Carbon::createFromTimestamp($this->subscription->latest_invoice->created);
    }

    public function billingAmount(): int
    {
        return (int) $this->subscription->plan->amount;
    }

    public function billingCurrency(): string
    {
        return $this->subscription->plan->currency;
    }

    public function originalPresentation(): array
    {
        return $this->subscription->toArray();
    }

    public function getPlan(): SubscriptionPlan
    {
        return new SubscriptionPlan($this->subscription->plan);
    }

    public function getSchedule(): ?SubscriptionSchedule
    {
        return $this->subscription->schedule ? new SubscriptionSchedule($this->subscription->schedule) : null;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'status' => $this->getStatus(),
            'is_active' => $this->getIsActive(),
            'is_expired' => $this->getIsExpired(),
            'trial_end' => $this->getTrialEnd(),
            'cancel_at' => $this->getCancelAt(),
            'cancelled_at' => $this->getCancelledAt(),
            'next_billing_date' => $this->getNextBillingDate(),
            'latest_billed_amount' => $this->latestBilledAmount(),
            'latest_billed_currency' => $this->latestBilledCurrency(),
            'latest_billed_date' => $this->latestBilledDate(),
            'billing_amount' => $this->billingAmount(),
            'billing_currency' => $this->billingCurrency(),
            'plan' => $this->getPlan()->toArray(),
            'schedule' => $this->getSchedule()?->toArray(),
            'original_presentation' => $this->originalPresentation(),
        ];
    }

    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
