<?php

namespace App\Payments;

use App\Contracts\Payments\PaymentGateway;
use App\Data\Payments\GatewayCheckout;
use App\Data\Payments\VerifiedGatewayPayment;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ShurjoPayGateway implements PaymentGateway
{
    private function credentials(PaymentMethod $method): array
    {
        $credentials = $method->credentials;

        foreach (['username', 'password', 'prefix', 'environment'] as $key) {
            if (! is_array($credentials) || empty($credentials[$key])) {
                throw new RuntimeException('ShurjoPay is not fully configured. Check the gateway settings.');
            }
        }

        if (! in_array($credentials['environment'], ['sandbox', 'live'], true)) {
            throw new RuntimeException('Invalid ShurjoPay environment.');
        }

        return $credentials;
    }

    private function baseUrl(array $credentials): string
    {
        return $credentials['environment'] === 'live'
            ? 'https://engine.shurjopayment.com/api'
            : 'https://sandbox.shurjopayment.com/api';
    }

    private function http(): PendingRequest
    {
        return Http::acceptJson()->asJson()->timeout(25)->connectTimeout(10)->withoutRedirecting();
    }

    private function token(PaymentMethod $method): array
    {
        $credentials = $this->credentials($method);
        $response = $this->http()->post($this->baseUrl($credentials).'/get_token', [
            'username' => $credentials['username'],
            'password' => $credentials['password'],
        ])->throw()->json();

        if (! is_array($response) || empty($response['token']) || empty($response['store_id'])) {
            throw new RuntimeException('ShurjoPay authentication did not return a usable token.');
        }

        return [$credentials, $response];
    }

    public function createCheckout(Transaction $transaction, PaymentMethod $method): GatewayCheckout
    {
        [$credentials, $auth] = $this->token($method);
        $user = $transaction->user;
        $invoice = $transaction->invoice;

        if (! $user || ! $invoice) {
            throw new RuntimeException('Payment transaction is missing its customer or invoice.');
        }

        $callback = route('payments.shurjopay.callback');
        $payload = [
            'prefix' => $credentials['prefix'],
            'token' => $auth['token'],
            'return_url' => $callback,
            'cancel_url' => $callback,
            'store_id' => (string) $auth['store_id'],
            'amount' => bcadd((string) $transaction->amount, '0', 2),
            'order_id' => $transaction->transaction_id,
            'currency' => $transaction->currency,
            'customer_name' => $user->name,
            'customer_address' => $credentials['customer_address'] ?? 'Bangladesh',
            'customer_email' => $user->email,
            'customer_phone' => $transaction->notes,
            'customer_city' => $credentials['customer_city'] ?? 'Dhaka',
            'customer_post_code' => $credentials['customer_post_code'] ?? '1200',
            'client_ip' => request()->ip(),
            'customer_country' => 'BD',
            'intent' => 'Sale',
            'value1' => (string) $invoice->invoice_number,
            'value2' => (string) $transaction->id,
        ];

        $response = $this->http()
            ->withToken($auth['token'], $auth['token_type'] ?? 'Bearer')
            ->post($this->baseUrl($credentials).'/secret-pay', $payload)
            ->throw()
            ->json();

        if (! is_array($response)) {
            throw new RuntimeException('ShurjoPay checkout returned an invalid response.');
        }

        $checkoutUrl = $response['checkout_url'] ?? null;
        $host = is_string($checkoutUrl) ? parse_url($checkoutUrl, PHP_URL_HOST) : null;

        if (! is_string($checkoutUrl) || ! filter_var($checkoutUrl, FILTER_VALIDATE_URL)
            || ! is_string($host) || (strtolower($host) !== 'shurjopayment.com' && ! str_ends_with(strtolower($host), '.shurjopayment.com'))) {
            throw new RuntimeException('ShurjoPay did not return a valid checkout URL.');
        }

        return new GatewayCheckout(
            redirectUrl: $checkoutUrl,
            providerReference: isset($response['sp_order_id']) ? (string) $response['sp_order_id'] : null,
            metadata: ['customer_order_id' => $transaction->transaction_id],
        );
    }

    public function verifyCallback(Request $request, PaymentMethod $method): VerifiedGatewayPayment
    {
        $providerOrderId = $request->input('order_id', $request->query('order_id'));

        if (! is_string($providerOrderId) || $providerOrderId === '' || strlen($providerOrderId) > 190) {
            throw new RuntimeException('ShurjoPay callback did not contain a valid order ID.');
        }

        [$credentials, $auth] = $this->token($method);
        $response = $this->http()
            ->withToken($auth['token'], $auth['token_type'] ?? 'Bearer')
            ->post($this->baseUrl($credentials).'/verification', ['order_id' => $providerOrderId])
            ->throw()
            ->json();

        if (isset($response[0]) && is_array($response[0])) {
            $response = $response[0];
        }

        if (! is_array($response)) {
            throw new RuntimeException('ShurjoPay verification returned an invalid response.');
        }

        $code = (string) ($response['sp_code'] ?? '');
        $successful = $code === '1000';

        return new VerifiedGatewayPayment(
            successful: $successful,
            transactionReference: (string) ($response['customer_order_id'] ?? ''),
            amount: (string) ($response['amount'] ?? ''),
            currency: strtoupper((string) ($response['currency'] ?? '')),
            providerReference: (string) ($response['order_id'] ?? $providerOrderId),
            failureReason: $successful ? null : (string) ($response['sp_message'] ?? $response['sp_massage'] ?? 'Payment was not successful.'),
            final: $successful || in_array($code, ['1001', '1002'], true) || in_array(strtolower((string) ($response['transaction_status'] ?? '')), ['failed', 'cancelled', 'declined'], true),
        );
    }
}
