<?php

namespace Appetiser\SearchLocation\Contracts\Places;

use Illuminate\Contracts\Support\Arrayable;

interface Place extends Arrayable
{
    public function lat(): float;

    public function lng(): float;

    public function name(): string;

    public function placeId(): string;

    public function line1(): ?string;

    public function line2(): ?string;

    public function city(): ?string;

    public function state(): string;

    public function postalCode(): ?string;

    public function countryCode(): string;

    public function formatted(): string;

    public function types(): array;

    public function vicinity(): ?string;

    public function utcOffsetInMinutes(): ?int;
}
