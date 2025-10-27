<?php

namespace Appetiser\SearchLocation\Contracts\Places;

use Illuminate\Contracts\Support\Arrayable;

interface PlacePrediction extends Arrayable
{
    public function description(): string;

    public function placeId(): string;

    public function types(): array;
}
