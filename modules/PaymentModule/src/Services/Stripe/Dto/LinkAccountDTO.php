<?php

namespace Appetiser\Payment\Services\Stripe\Dto;

final class LinkAccountDTO
{
    private function __construct(
        public readonly string $accountId,
        public readonly string $refreshUrl,
        public readonly string $returnUrl
    ) {}

    public static function create(
        string $accountId,
        string $refreshUrl,
        string $returnUrl
    ): LinkAccountDTO {
        return new self(
            accountId: $accountId,
            refreshUrl: $refreshUrl,
            returnUrl: $returnUrl
        );
    }
}
