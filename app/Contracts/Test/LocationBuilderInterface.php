<?php

namespace App\Contracts\Test;

interface LocationBuilderInterface
{
    public function setAddress(string $address): LocationBuilderInterface;

    public function setPlaceId(string $placeId): LocationBuilderInterface;

    public function setLatitude(float $latitude): LocationBuilderInterface;

    public function setLongitude(float $longitude): LocationBuilderInterface;

    public function setLineOne(?string $lineOne): ?LocationBuilderInterface;

    public function setLineTwo(?string $lineTwo): ?LocationBuilderInterface;

    public function setCity(?string $city): ?LocationBuilderInterface;

    public function setState(string $state): LocationBuilderInterface;

    public function setPostalCode(string $postalCode): LocationBuilderInterface;

    public function getAddress(): string;

    public function getPlaceId(): string;

    public function getLatitude(): float;

    public function getLongitude(): float;

    public function getLineOne(): ?string;

    public function getLineTwo(): ?string;

    public function getCity(): ?string;

    public function getState(): string;

    public function getPostalCode(): string;

    public function build(): array;
}
