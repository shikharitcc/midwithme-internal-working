<?php

namespace Appetiser\Payment\Support\Subscription;

use Illuminate\Contracts\Support\Arrayable;
use JsonSerializable;
use Stripe\Plan;

class SubscriptionPlan implements Arrayable, JsonSerializable
{
    protected Plan $plan;

    protected $additionalData = [];

    public function __construct(Plan $plan)
    {
        $this->plan = $plan;
    }

    public function getId(): string
    {
        return $this->plan->id;
    }

    public function getLabel(): ?string
    {
        return $this->plan->nickname;
    }

    public function getProductName(): string
    {
        return $this->plan->product->name;
    }

    public function getProductImageUrl(): ?string
    {
        return data_get($this->plan->product->images, 0);
    }

    public function getProductFeatures(): ?array
    {
        return $this->plan->product->features;
    }

    public function getAmount(): int
    {
        return (int) $this->plan->amount;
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

    public function getOriginalPresentation(): array
    {
        return $this->plan->toArray();
    }

    public function setAdditionalData(array $additionalData): self
    {
        $this->additionalData = $additionalData;

        return $this;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'label' => $this->getLabel(),
            'product_name' => $this->getProductName(),
            'product_image_url' => $this->getProductImageUrl(),
            'product_features' => $this->getProductFeatures(),
            'amount' => $this->getAmount(),
            'currency' => $this->getCurrency(),
            'interval' => $this->getInterval(),
            'interval_count' => $this->getIntervalCount(),
            'additional_data' => $this->additionalData,
            'original_presentation' => $this->getOriginalPresentation(),
        ];
    }

    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
