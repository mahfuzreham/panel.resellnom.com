<?php

namespace App\Payments;

use App\Contracts\Payments\PaymentGateway;
use App\Data\Payments\GatewayCheckout;
use App\Data\Payments\VerifiedGatewayPayment;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Stripe\StripeClient;

final class StripeGateway implements PaymentGateway
{
    private function client(PaymentMethod $method): StripeClient
    {
        $credentials = $method->credentials;
        $secret = is_array($credentials) ? ($credentials['secret_key'] ?? null) : null;

        if (! is_string($secret) || ! preg_match('/^sk_(test|live)_[A-Za-z0-9]+$/', $secret)) {
            throw new \RuntimeException('Stripe secret key is missing or invalid.');
        }

        return new StripeClient($secret);
    }

    private function minorUnits(string $amount, string $currency): int
    {
        $zeroDecimal = ['bif','clp','djf','gnf','jpy','kmf','krw','mga','pyg','rwf','ugx','vnd','vuv','xaf','xof','xpf'];
        $threeDecimal = ['bhd','jod','kwd','omr','tnd'];
        $currency = strtolower($currency);

        // Invoice and transaction columns currently store two decimal places.
        if (in_array($currency, $zeroDecimal, true) || in_array($currency, $threeDecimal, true)) {
            throw new \RuntimeException('This Stripe currency precision is not supported by the current invoice schema.');
        }

        if (! preg_match('/^[a-z]{3}$/', $currency) || ! is_numeric($amount) || bccomp($amount, '0', 2) <= 0) {
            throw new \RuntimeException('Invoice amount or currency is invalid for Stripe Checkout.');
        }

        $minor = bcmul($amount, '100', 0);
        if (! is_numeric($minor) || (float) $minor > 999999999) {
            throw new \RuntimeException('Invoice amount is outside Stripe Checkout limits.');
        }

        return (int) $minor;
    }

    /** @return array{status: 'open'|'complete'|'expired', url: ?string} */
    public function resumeCheckout(Transaction $transaction, PaymentMethod $method): array
    {
        if (! $transaction->gateway_reference) {
            return ['status' => 'expired', 'url' => null];
        }

        $session = $this->client($method)->checkout->sessions->retrieve($transaction->gateway_reference);
        if (($session->metadata->transaction_id ?? null) !== (string) $transaction->id
            || ($session->client_reference_id ?? null) !== (string) $transaction->id) {
            throw new \RuntimeException('Existing Stripe Checkout session does not match this transaction.');
        }

        if ($session->status === 'open' && is_string($session->url)
            && str_starts_with($session->url, 'https://checkout.stripe.com/')) {
            return ['status' => 'open', 'url' => $session->url];
        }

        return ['status' => $session->status === 'complete' ? 'complete' : 'expired', 'url' => null];
    }

    public function createCheckout(Transaction $transaction, PaymentMethod $method): GatewayCheckout
    {
        $invoice = $transaction->invoice;
        $customer = $transaction->user;
        if (! $invoice || ! $customer) {
            throw new \RuntimeException('Stripe transaction is missing its invoice or customer.');
        }

        $session = $this->client($method)->checkout->sessions->create([
            'mode' => 'payment',
            'success_url' => route('payments.stripe.return', ['invoice' => $invoice->id]).'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('payments.stripe.cancel', ['invoice' => $invoice->id]),
            'customer_email' => $customer->email,
            'client_reference_id' => (string) $transaction->id,
            'metadata' => [
                'transaction_id' => (string) $transaction->id,
                'invoice_id' => (string) $invoice->id,
                'invoice_number' => (string) $invoice->invoice_number,
            ],
            'payment_intent_data' => [
                'metadata' => [
                    'transaction_id' => (string) $transaction->id,
                    'invoice_id' => (string) $invoice->id,
                ],
            ],
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => strtolower($transaction->currency),
                    'unit_amount' => $this->minorUnits((string) $transaction->amount, (string) $transaction->currency),
                    'product_data' => [
                        'name' => 'Invoice '.$invoice->invoice_number,
                        'description' => 'ResellNom hosting and billing service',
                    ],
                ],
            ]],
        ], ['idempotency_key' => (string) $transaction->idempotency_key]);

        if (! is_string($session->id) || ! is_string($session->url)
            || ! str_starts_with($session->url, 'https://checkout.stripe.com/')) {
            throw new \RuntimeException('Stripe did not return a valid hosted Checkout URL.');
        }

        return new GatewayCheckout(
            redirectUrl: $session->url,
            providerReference: $session->id,
            metadata: ['mode' => 'payment'],
        );
    }

    public function verifyCallback(Request $request, PaymentMethod $method): VerifiedGatewayPayment
    {
        throw new \LogicException('Stripe payments are verified only through signed webhooks.');
    }
}
