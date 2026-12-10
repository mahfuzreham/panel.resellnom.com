<?php

namespace App\\Contracts\\Payments;

use App\\Data\\Payments\\GatewayCheckout;
use App\\Data\\Payments\\VerifiedGatewayPayment;
use App\\Models\\PaymentMethod;
use App\\Models\\Transaction;
use Illuminate\\Http\\Request;

interface PaymentGateway
{
    /**
     * Create a provider checkout session for an already-persisted pending transaction.
     * Implementations must use the transaction ID as an idempotency reference where supported.
     */
    public function createCheckout(Transaction $transaction, PaymentMethod $method): GatewayCheckout;

    /**
     * Verify the provider callback cryptographically and return normalized payment data.
     * Never trust amount, currency, or success flags from an unverified browser redirect.
     */
    public function verifyCallback(Request $request, PaymentMethod $method): VerifiedGatewayPayment;
}
