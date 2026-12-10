<?php

namespace App\\Data\\Payments;

final readonly class GatewayCheckout
{
    public function __construct(
        public ?string $redirectUrl,
        public ?string $providerReference = null,
        public array $metadata = [],
    ) {}
}
