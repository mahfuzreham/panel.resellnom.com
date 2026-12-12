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

        $transaction = DB::transaction(function () use ($request, $invoice, $paymentMethod): Transaction {
            $locked = Invoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['unpaid', 'partially_paid', 'overdue'], true), 422);
            $remaining = bcsub((string) $locked->total, (string) $locked->paid_total, 2);
            abort_if(bccomp($remaining, '0.00', 2) <= 0, 422, 'This invoice has no outstanding balance.');

            $existing = Transaction::where('invoice_id', $locked->id)
                ->where('payment_method_id', $paymentMethod->id)
                ->where('status', 'pending')
                ->whereNotNull('gateway_reference')
                ->latest('id')
                ->first();

            if ($existing) {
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
            if ($transaction->gateway_reference) {
                // Do not create another provider session for a previously initialized transaction.
                // The customer can safely restart from the invoice page if the original session expires.
                throw new \RuntimeException('A Stripe checkout is already pending for this invoice. Please wait for its result or contact billing support.');
            }

            $checkout = $gateways->forMethod($paymentMethod)->createCheckout($transaction, $paymentMethod);
            abort_unless($checkout->providerReference && $checkout->redirectUrl, 502, 'Stripe did not return a valid Checkout session.');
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
