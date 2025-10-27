<?php

namespace App\Forms\Components;

use Appetiser\SearchLocation\Facades\Places;
use Closure;
use Filament\Forms\Components\Select;

class GooglePlaceField extends Select
{
    public string|Closure|null $country = null;

    protected array|Closure|null $parameters = [
        'types' => 'address',
    ];

    protected function setUp(): void
    {
        parent::setup();

        if (! cache('sessionToken')) {
            cache(['sessionToken' => (string) str()->uuid()], now()->addHours(4));
        }

        $this->getSearchResultsUsing(function (GooglePlaceField $component, ?string $search) {
            if ($country = $component->getCountry()) {
                $this->parameters['components'] = "country:$country";
            }

            $this->parameters['sessiontoken'] = cache('sessionToken');

            $places = Places::autocomplete($search, $this->getParameters());

            return collect($places)
                ->mapWithKeys(function ($place) {
                    return [$place->placeId() => $place->description()];
                })->toArray();
        });

        $this->getOptionLabelUsing(static function (GooglePlaceField $component, $state) {
            $place = Places::getPlaceDetails($state);

            return $place->formatted();
        });
    }

    public function parameters(array|Closure|null $parameters): static
    {
        $this->parameters = [
            ...$this->parameters,
            ...$parameters,
        ];

        return $this;
    }

    public function getParameters(): ?array
    {
        return $this->evaluate($this->parameters);
    }

    public function country(string|Closure|null $country): static
    {
        $this->country = strtolower($country);

        return $this;
    }

    public function getCountry(): ?string
    {
        if (! $this->evaluate($this->country)) {
            return config('appetiser.search_location.services.google.places_restrict_country');
        }

        return $this->evaluate($this->country);
    }

    public function getSessionToken(): ?string
    {
        return $this->evaluate($this->country);
    }
}
