<?php

namespace Appetiser\SearchLocation\Contracts\Places;

use Illuminate\Support\Collection;

interface Api
{
    public function getPlaceDetails(string $placeId): Place;

    public function autocomplete(string $search, array $params = []): Collection;

    public function nearbyCoordinates(float $lat, float $lng, int $radius = 20000): Collection;
}
