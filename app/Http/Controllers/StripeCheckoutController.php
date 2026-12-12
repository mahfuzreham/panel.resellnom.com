<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Payments\GatewayManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

final class StripeCheckoutController extends Controller
{
    public function checkout(Request $request, Invoice $invoice, PaymentMethod $paymentMethod, GatewayManager $gateways): RedirectResponse
    {
        abort_unless($invoice->user_id === $request->user()->id, 404);
        abort_unless($paymentMethod->adapter === 'stripe' && $paymentMethod->status === 'active', 404);

        $currencies = $paymentMethod->currencies;
        abort_unless(is_array($currencies) && in_array(strtoupper($invoice->currency), array_map('strtoupper', $currencies), true), 422, 'This Stripe payment method is not enabled for the invoice currency.');

        $transaction = DB::transaction(function () use ($request, $invoice, $paymentMethod): Transaction {
            $locked = Invoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['unpaid', 'partially_paid', 'overdue'], true), 422);
            $remaining = bcsub((string) $locked->total, (string) $locked->paid_total, 2);
            abort_if(bccomp($remaining, '0.00', 2) <= 0, 422, 'This invoice has no outstanding balance.');

            $existing = Transaction::where('invoice_id', $locked->id)
                ->where('status', 'pending')
                ->latest('id')
                ->first();

            if ($existing) {
                abort_unless($existing->source === 'gateway' && $existing->payment_method_id === $paymentMethod->id, 409, 'Another payment is already awaiting verification for this invoice.');
                return $existing;
            }

            return Transaction::create([
                'user_id' => $request->user()->id,
                'invoice_id' => $locked->id,
                'payment_method_id' => $paymentMethod->id,
                'transaction_id' => 'RNSTR'.now()->format('ymd').Str::upper(Str::random(12)),
                'amount' => $remaining,
                'currency' => $locked->currency,
                'status' => 'pending',
                'source' => 'gateway',
                'idempotency_key' => (string) Str::uuid(),
                'notes' => 'Stripe Checkout',
            ]);
        });

        try {
            $gateway = $gateways->forMethod($paymentMethod);

            if ($transaction->gateway_reference) {
                if (! method_exists($gateway, 'resumeCheckout')) {
                    throw new \RuntimeException('This gateway cannot resume an existing payment session.');
                }

                $resume = $gateway->resumeCheckout($transaction, $paymentMethod);
                if ($resume['status'] === 'open' && is_string($resume['url'])) {
                    return redirect()->away($resume['url']);
                }

                if ($resume['status'] === 'complete') {
                    return redirect()->route('payments.create', $invoice)
                        ->with('status', 'Stripe has completed this checkout. Your invoice will update when its signed webhook is received.');
                }

                $transaction->update([
                    'status' => 'failed',
                    'verified_at' => now(),
                    'notes' => 'Previous Stripe Checkout session expired.',
                ]);

                $transaction = DB::transaction(function () use ($request, $invoice, $paymentMethod): Transaction {
                    $locked = Invoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();
                    abort_unless(in_array($locked->status, ['unpaid', 'partially_paid', 'overdue'], true), 422);
                    $remaining = bcsub((string) $locked->total, (string) $locked->paid_total, 2);
                    abort_if(bccomp($remaining, '0.00', 2) <= 0, 422, 'This invoice has no outstanding balance.');

                    $otherPending = Transaction::where('invoice_id', $locked->id)
                        ->where('status', 'pending')->exists();
                    abort_if($otherPending, 409, 'Another payment attempt is still pending.');

                    return Transaction::create([
                        'user_id' => $request->user()->id,
                        'invoice_id' => $locked->id,
                        'payment_method_id' => $paymentMethod->id,
                        'transaction_id' => 'RNSTR'.now()->format('ymd').Str::upper(Str::random(12)),
                        'amount' => $remaining,
                        'currency' => $locked->currency,
                        'status' => 'pending',
                        'source' => 'gateway',
                        'idempotency_key' => (string) Str::uuid(),
                        'notes' => 'Stripe Checkout retry',
                    ]);
                });
            }

            $checkout = $gateway->createCheckout($transaction, $paymentMethod);
            abort_unless($checkout->providerReference && $checkout->redirectUrl, 502, 'Stripe did not return a valid Checkout session.');
            abort_unless(str_starts_with($checkout->redirectUrl, 'https://checkout.stripe.com/'), 502, 'Stripe returned an unexpected checkout host.');
            $transaction->update(['gateway_reference' => $checkout->providerReference]);

            return redirect()->away($checkout->redirectUrl);
        } catch (Throwable $exception) {
            report($exception);
            if (! $transaction->gateway_reference) {
                $transaction->update(['status' => 'failed', 'notes' => 'Stripe Checkout initialization failed.']);
            }

            return redirect()->route('payments.create', $invoice)->withErrors([
                'payment' => 'Stripe Checkout could not be started. Please try again or contact billing support.',
            ]);
        }
    }

    public function returned(Request $request, Invoice $invoice): RedirectResponse
    {
        abort_unless($invoice->user_id === $request->user()->id, 404);

        return redirect()->route('payments.create', $invoice)
            ->with('status', 'You returned from Stripe. Your invoice will update after the signed Stripe webhook confirms payment.');
    }

    public function cancelled(Request $request, Invoice $invoice): RedirectResponse
    {
        abort_unless($invoice->user_id === $request->user()->id, 404);

        return redirect()->route('payments.create', $invoice)
            ->with('status', 'Stripe Checkout was cancelled. No payment has been recorded.');
    }
}
