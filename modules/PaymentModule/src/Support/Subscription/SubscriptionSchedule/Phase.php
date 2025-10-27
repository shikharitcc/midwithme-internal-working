<?php

namespace Appetiser\Payment\Support\Subscription\SubscriptionSchedule;

use Appetiser\Payment\Support\Subscription\SubscriptionSchedule\Item\Plan;
use Carbon\Carbon;
use Stripe\StripeObject;

class Phase
{
    protected StripeObject $phase;

    public function __construct(StripeObject $phase)
    {
        $this->phase = $phase;
    }

    public function getStartDate(): Carbon
    {
        return $this->phase->start_date ? Carbon::createFromTimestamp($this->phase->start_date) : null;
    }

    public function getEndDate(): Carbon
    {
        return $this->phase->end_date ? Carbon::createFromTimestamp($this->phase->end_date) : null;
    }

    public function getItems(): array
    {
        return collect($this->phase->items)
            ->map(function (StripeObject $item) {
                return [
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'plan' => (new Plan($item->plan))->toArray(),
                ];
            })
            ->toArray();
    }

    public function toArray(): array
    {
        return [
            'start_date' => $this->getStartDate(),
            'end_date' => $this->getEndDate(),
            'items' => $this->getItems(),
        ];
    }
}
