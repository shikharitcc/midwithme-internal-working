<?php

namespace Appetiser\Payment\Services\Stripe\Dto;

final class CreateAccountDTO
{
    private function __construct(
        public readonly string $firstName,
        public readonly string $lastName,
        public readonly string $email
    ) {}

    public static function create(
        string $firstName,
        string $lastName,
        string $email

    ): CreateAccountDTO {
        return new self(
            firstName: $firstName,
            lastName: $lastName,
            email: $email
        );
    }
}
