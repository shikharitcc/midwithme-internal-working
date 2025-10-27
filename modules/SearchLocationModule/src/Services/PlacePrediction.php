<?php

namespace Appetiser\SearchLocation\Services;

use Appetiser\SearchLocation\Contracts\Places\PlacePrediction as PlacePredictionContract;

class PlacePrediction implements PlacePredictionContract
{
    use InteractsWithApiResponse;

    public function description(): string
    {
        return $this->getValue('description');
    }

    public function placeId(): string
    {
        return $this->getValue('place_id');
    }

    public function types(): array
    {
        return $this->getValue('types');
    }

    public function toArray(): array
    {
        return [
            'place_id' => $this->placeId(),
            'full_name' => $this->description(),
        ];
    }
}
