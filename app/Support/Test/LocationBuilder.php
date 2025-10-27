<?php

namespace App\Support\Test;

use App\Contracts\Test\LocationBuilderInterface;

class LocationBuilder implements LocationBuilderInterface
{
    private string $address;

    private string $placeId;

    private float $latitude;

    private float $longitude;

    private ?string $lineOne;

    private ?string $lineTwo;

    private ?string $city;

    private string $state;

    private string $postalCode;

    public function setAddress(string $address): LocationBuilder
    {
        $this->address = $address;

        return $this;
    }

    public function setPlaceId(string $placeId): LocationBuilder
    {
        $this->placeId = $placeId;

        return $this;
    }

    public function setLatitude(float $latitude): LocationBuilder
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function setLongitude(float $longitude): LocationBuilder
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function setLineOne(?string $lineOne): ?LocationBuilder
    {
        $this->lineOne = $lineOne;

        return $this;
    }

    public function setLineTwo(?string $lineTwo): ?LocationBuilder
    {
        $this->lineTwo = $lineTwo;

        return $this;
    }

    public function setCity(?string $city): ?LocationBuilder
    {
        $this->city = $city;

        return $this;
    }

    public function setState(string $state): LocationBuilder
    {
        $this->state = $state;

        return $this;
    }

    public function setPostalCode(string $postalCode): LocationBuilder
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getPlaceId(): string
    {
        return $this->placeId;
    }

    public function getLatitude(): float
    {
        return $this->latitude;
    }

    public function getLongitude(): float
    {
        return $this->longitude;
    }

    public function getLineOne(): ?string
    {
        return $this->lineOne;
    }

    public function getLineTwo(): ?string
    {
        return $this->lineTwo;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function build(): array
    {
        return [
            'address' => $this->address,
            'place_id' => $this->placeId,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'line_one' => $this->lineOne,
            'line_two' => $this->lineTwo,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postalCode,
        ];
    }
}
