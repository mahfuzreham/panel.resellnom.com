<?php

namespace App\Data\Payments;

final readonly class VerifiedGatewayPayment
{
    public function __construct(
        public bool $successful,
        public string $transactionReference,
        public string $amount,
        public string $currency,
        public ?string $providerReference = null,
        public ?string $failureReason = null,
        public bool $final = true,
    ) {}
}
