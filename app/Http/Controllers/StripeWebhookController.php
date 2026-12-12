<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Services\Provisioning\PaidInvoiceProvisioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stripe\Webhook;
use Throwable;

final class StripeWebhookController extends Controller
{
    public function handle(Request $request, PaidInvoiceProvisioner $provisioner)
    {
        $signature = $request->header('Stripe-Signature');
        if (! is_string($signature) || $signature === '') {
            return response('Missing Stripe signature', 400);
        }

        $methods = PaymentMethod::where('adapter', 'stripe')->get();
        $event = null;
        $matchedMethod = null;

        foreach ($methods as $method) {
            $credentials = $method->credentials;
            $secret = is_array($credentials) ? ($credentials['webhook_secret'] ?? null) : null;
            $apiSecret = is_array($credentials) ? ($credentials['secret_key'] ?? null) : null;
            if (! is_string($secret) || ! str_starts_with($secret, 'whsec_')
                || ! is_string($apiSecret) || ! str_starts_with($apiSecret, 'sk_')) {
                continue;
            }

            try {
                $candidate = Webhook::constructEvent($request->getContent(), $signature, $secret);
                if ((bool) $candidate->livemode !== str_starts_with($apiSecret, 'sk_live_')) {
                    return response('Stripe mode does not match configured API key', 400);
                }
                $event = $candidate;
                $matchedMethod = $method;
                break;
            } catch (\Stripe\Exception\SignatureVerificationException $exception) {
                continue;
            } catch (\UnexpectedValueException $exception) {
                return response('Invalid webhook payload', 400);
            }
        }

        if (! $event || ! $matchedMethod) {
            return response('Invalid Stripe signature', 400);
        }

        $supported = [
            'checkout.session.completed',
            'checkout.session.async_payment_succeeded',
            'checkout.session.async_payment_failed',
            'checkout.session.expired',
        ];

        if (! in_array($event->type, $supported, true)) {
            return response('Event ignored', 200);
        }

        $session = $event->data->object;
        $transactionId = $session->metadata->transaction_id ?? $session->client_reference_id ?? null;
        if (! is_string($transactionId) || ! ctype_digit($transactionId)) {
            return response('Missing transaction metadata', 400);
        }

        try {
            $invoiceId = DB::transaction(function () use ($event, $session, $transactionId, $matchedMethod): ?int {
                $transaction = Transaction::whereKey((int) $transactionId)
                    ->where('payment_method_id', $matchedMethod->id)
                    ->where('source', 'gateway')
                    ->lockForUpdate()
                    ->first();

                if (! $transaction) {
                    throw new \RuntimeException('Stripe transaction not found.');
                }

                if ($transaction->gateway_reference !== $session->id) {
                    throw new \RuntimeException('Stripe Checkout session does not match the pending transaction.');
                }

                $inserted = DB::table('stripe_webhook_events')->insertOrIgnore([
                    'event_id' => $event->id,
                    'event_type' => $event->type,
                    'livemode' => (bool) $event->livemode,
                    'processed_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($inserted === 0) {
                    return null;
                }

                if ($transaction->status === 'completed') {
                    return (int) $transaction->invoice_id;
                }

                if ($event->type === 'checkout.session.expired' || $event->type === 'checkout.session.async_payment_failed') {
                    if ($transaction->status === 'pending') {
                        $transaction->update(['status' => 'failed', 'verified_at' => now()]);
                    }
                    return null;
                }

                if (($session->payment_status ?? null) !== 'paid') {
                    return null;
                }

                $invoice = Invoice::whereKey($transaction->invoice_id)->lockForUpdate()->firstOrFail();
                $currency = strtoupper((string) ($session->currency ?? ''));
                $expectedCurrency = strtoupper((string) $transaction->currency);
                $exponent = in_array(strtolower($expectedCurrency), ['bif','clp','djf','gnf','jpy','kmf','krw','mga','pyg','rwf','ugx','vnd','vuv','xaf','xof','xpf'], true)
                    ? 0
                    : (in_array(strtolower($expectedCurrency), ['bhd','jod','kwd','omr','tnd'], true) ? 3 : 2);

                if ($exponent === 0 && bccomp((string) $transaction->amount, bcadd((string) $transaction->amount, '0', 0), 2) !== 0) {
                    throw new \RuntimeException('Fractional amounts are not valid for this zero-decimal Stripe currency.');
                }

                $multiplier = $exponent === 0 ? '1' : ($exponent === 3 ? '1000' : '100');
                $expectedMinor = (int) bcmul((string) $transaction->amount, $multiplier, 0);

                if ($currency !== $expectedCurrency || (int) ($session->amount_total ?? -1) !== $expectedMinor) {
                    throw new \RuntimeException('Stripe payment amount or currency does not match the invoice.');
                }

                $newPaid = bcadd((string) $invoice->paid_total, (string) $transaction->amount, 2);
                if (bccomp($newPaid, (string) $invoice->total, 2) > 0) {
                    throw new \RuntimeException('Stripe payment would exceed the invoice balance.');
                }

                $invoice->paid_total = $newPaid;
                $invoice->status = bccomp($newPaid, (string) $invoice->total, 2) >= 0 ? 'paid' : 'partially_paid';
                $invoice->save();

                $transaction->update([
                    'status' => 'completed',
                    'verified_at' => now(),
                    'transaction_id' => (string) ($session->payment_intent ?? $transaction->transaction_id),
                ]);

                return (int) $invoice->id;
            });

            if ($invoiceId) {
                $provisioner->dispatchIfPaid($invoiceId);
            }

            return response('OK', 200);
        } catch (Throwable $exception) {
            report($exception);
            return response('Webhook processing failed; Stripe may retry.', 500);
        }
    }
}
