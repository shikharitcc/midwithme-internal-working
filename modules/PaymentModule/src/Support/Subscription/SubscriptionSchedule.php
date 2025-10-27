<?php

namespace Appetiser\Payment\Support\Subscription;

use Appetiser\Payment\Support\Subscription\SubscriptionSchedule\Phase;
use Stripe\StripeObject;
use Stripe\SubscriptionSchedule as StripeSubscriptionSchedule;

class SubscriptionSchedule
{
    public function __construct(protected StripeSubscriptionSchedule $subscriptionSchedule) {}

    public function getId(): string
    {
        return $this->subscriptionSchedule->id;
    }

    public function getPhases(): array
    {
        return collect($this->subscriptionSchedule->phases)
            ->map(function (StripeObject $phase) {
                return (new Phase($phase))->toArray();
            })
            ->toArray();
    }

    public function getStatus(): string
    {
        return $this->subscriptionSchedule->status;
    }

    public function getOriginalPresentation(): array
    {
        return $this->subscriptionSchedule->toArray();
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'status' => $this->getStatus(),
            'phases' => $this->getPhases(),
            'original_presentation' => $this->getOriginalPresentation(),
        ];
    }
}
