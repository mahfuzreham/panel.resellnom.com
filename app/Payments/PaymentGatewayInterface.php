<?php
declare(strict_types=1);

namespace ResellNom\Payments;

/**
 * Provider-neutral payment contract. Implementations must verify callbacks,
 * enforce idempotency, and never trust a browser redirect as proof of payment.
 */
interface PaymentGatewayInterface
{
    public function code(): string;

    public function createPayment(array $invoice, array $customer, string $returnUrl, string $cancelUrl): array;

    public function verifyCallback(array $payload, array $headers): array;

    public function queryPayment(string $gatewayReference): array;

    public function refund(string $gatewayReference, string $amount, string $currency): array;
}
