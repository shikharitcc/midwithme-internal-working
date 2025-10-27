<?php

namespace Appetiser\SearchLocation\Services;

use Appetiser\SearchLocation\Contracts\Places\Api;
use Appetiser\SearchLocation\Contracts\Places\Place as PlaceContract;
use Illuminate\Support\Collection;

class PlacesApi implements Api
{
    private \SKAgarwal\GoogleApi\PlacesApi $googlePlacesApi;

    public function __construct(private ?string $restrictCountry = null)
    {
        $this->googlePlacesApi = app(\SKAgarwal\GoogleApi\PlacesApi::class);
    }

    public function getPlaceDetails(string $placeId): PlaceContract
    {
        $response = $this->googlePlacesApi->placeDetails($placeId);

        return new Place(data_get($response, 'result'));
    }

    public function autocomplete(string $search, array $params = []): Collection
    {
        if ($this->restrictCountry) {
            $params = array_merge(
                $params,
                [
                    'components' => "country:$this->restrictCountry",
                ]
            );
        }

        return collect(
            data_get($this->googlePlacesApi->placeAutocomplete($search, $params), 'predictions')
        )
            ->map(function ($prediction) {
                return new PlacePrediction($prediction);
            });
    }

    public function nearbyCoordinates(float $lat, float $lng, int $radius = 20000): Collection
    {
        $location = "$lat,$lng";

        $response = $this->googlePlacesApi->nearbySearch($location, $radius);
        $places = data_get($response, 'results');

        return collect($places)
            ->map(
                function (array $item) {
                    return new Place($item);
                }
            );
    }
}
