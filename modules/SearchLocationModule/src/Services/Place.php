<?php

namespace Appetiser\SearchLocation\Services;

use Appetiser\SearchLocation\Contracts\Places\Place as PlaceContract;

class Place implements PlaceContract
{
    use InteractsWithApiResponse;

    private function getAddressComponent(string $type, $longName = true): mixed
    {
        return collect($this->getValue('address_components'))
            ->first(
                function (array $component) use ($type) {
                    return in_array($type, $component['types']);
                }
            )[$longName ? 'long_name' : 'short_name'] ?? null;
    }

    public function lat(): float
    {
        return $this->getValue('geometry.location.lat');
    }

    public function lng(): float
    {
        return $this->getValue('geometry.location.lng');
    }

    public function name(): string
    {
        return $this->getValue('name');
    }

    public function placeId(): string
    {
        return $this->getValue('place_id');
    }

    public function line1(): ?string
    {
        return $this->getAddressComponent('street_number') ?: $this->getAddressComponent('route', false);
    }

    public function line2(): ?string
    {
        if (! $this->getAddressComponent('street_number')) {
            return null;
        }

        return $this->getAddressComponent('route', false);
    }

    public function city(): ?string
    {
        return $this->getAddressComponent('locality');
    }

    public function state(): string
    {
        return $this->getAddressComponent('administrative_area_level_1', false);
    }

    public function postalCode(): ?string
    {
        return $this->getAddressComponent('postal_code');
    }

    public function countryCode(): string
    {
        return $this->getAddressComponent('country', false);
    }

    public function formatted(): string
    {
        return $this->getValue('formatted_address') ?: $this->getValue('name');
    }

    public function types(): array
    {
        return $this->getValue('types');
    }

    public function vicinity(): ?string
    {
        return $this->getValue('vicinity');
    }

    public function toArray(): array
    {
        $arr = [
            'place_id' => $this->placeId(),
            'full_name' => $this->formatted(),

            'line1' => $this->line1(),
            'line2' => $this->line2(),
            'city' => $this->city(),
            'state' => $this->state(),
            'postal_code' => $this->postalCode(),
        ];

        if ($this->lat()) {
            $arr['latitude'] = $this->lat();
            $arr['longitude'] = $this->lng();
        }

        return $arr;
    }

    public function utcOffsetInMinutes(): ?int
    {
        return $this->getValue('utc_offset');
    }
}
