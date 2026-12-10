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
use RuntimeException;
use Throwable;

class ShurjoPayController extends Controller
{
    public function checkout(Request $request, Invoice $invoice, PaymentMethod $paymentMethod, GatewayManager $gateways): RedirectResponse
    {
        abort_unless($invoice->user_id === $request->user()->id, 404);
        abort_unless($paymentMethod->adapter === 'shurjopay' && $paymentMethod->status === 'active', 404);
        $data = $request->validate(['phone' => ['required','string','max:40']]);

        $transaction = DB::transaction(function () use ($request, $invoice, $paymentMethod, $data): Transaction {
            $locked = Invoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['unpaid', 'partially_paid', 'overdue'], true), 422);
            $remaining = (float) $locked->total - (float) $locked->paid_total;
            abort_if($remaining <= 0, 422, 'This invoice has no outstanding balance.');

            return Transaction::create([
                'user_id' => $request->user()->id,
                'invoice_id' => $locked->id,
                'payment_method_id' => $paymentMethod->id,
                'transaction_id' => 'RN'.now()->format('ymd').Str::upper(Str::random(12)),
                'amount' => number_format($remaining, 2, '.', ''),
                'currency' => $locked->currency,
                'status' => 'pending',
                'source' => 'gateway',
                'idempotency_key' => (string) Str::uuid(),
                'notes' => $data['phone'],
            ]);
        });

        try {
            $checkout = $gateways->forMethod($paymentMethod)->createCheckout($transaction, $paymentMethod);
            $transaction->gateway_reference = $checkout->providerReference;
            $transaction->save();

            if (! $checkout->redirectUrl) {
                throw new RuntimeException('ShurjoPay checkout URL is missing.');
            }

            return redirect()->away($checkout->redirectUrl);
        } catch (Throwable $exception) {
            report($exception);
            $transaction->update(['status' => 'failed', 'notes' => 'Checkout initialization failed.']);
            return redirect()->route('payments.create', $invoice)->withErrors([
                'payment' => 'ShurjoPay checkout could not be started. Please try again or contact billing support.',
            ]);
        }
    }

    public function callback(Request $request, GatewayManager $gateways): RedirectResponse
    {
        $providerOrderId = $request->input('order_id', $request->query('order_id'));

        if (! is_string($providerOrderId) || $providerOrderId === '') {
            return redirect()->route('dashboard')->withErrors(['payment' => 'Payment reference was not received.']);
        }

        $transaction = Transaction::with(['invoice', 'paymentMethod'])
            ->where('source', 'gateway')
            ->where('gateway_reference', $providerOrderId)
            ->first();

        if (! $transaction || ! $transaction->invoice || ! $transaction->paymentMethod) {
            return redirect()->route('dashboard')->withErrors(['payment' => 'Payment record could not be found.']);
        }

        if ($transaction->status === 'completed') {
            return redirect()->route('dashboard')->with('status', 'This payment has already been confirmed.');
        }

        try {
            $verified = $gateways->forMethod($transaction->paymentMethod)->verifyCallback($request, $transaction->paymentMethod);

            DB::transaction(function () use ($transaction, $verified): void {
                $locked = Transaction::whereKey($transaction->id)->lockForUpdate()->firstOrFail();

                if ($locked->status === 'completed') {
                    return;
                }

                abort_unless($locked->status === 'pending', 422, 'This payment is no longer pending.');
                abort_unless(hash_equals($locked->transaction_id, $verified->transactionReference), 422, 'Payment reference mismatch.');

                if (! $verified->successful) {
                    $locked->status = 'failed';
                    $locked->verified_at = now();
                    $locked->save();
                    return;
                }

                abort_unless(strtoupper($locked->currency) === strtoupper($verified->currency), 422, 'Payment currency mismatch.');
                abort_unless(is_numeric($verified->amount) && bccomp($locked->amount, $verified->amount, 2) === 0, 422, 'Payment amount mismatch.');

                $invoice = Invoice::whereKey($locked->invoice_id)->lockForUpdate()->firstOrFail();
                $newPaid = bcadd((string) $invoice->paid_total, (string) $locked->amount, 2);
                abort_if(bccomp($newPaid, (string) $invoice->total, 2) > 0, 422, 'Payment would exceed invoice total.');

                $invoice->paid_total = $newPaid;
                $invoice->status = bccomp($newPaid, (string) $invoice->total, 2) >= 0 ? 'paid' : 'partially_paid';
                $invoice->save();

                $locked->status = 'completed';
                $locked->verified_at = now();
                $locked->gateway_reference = $verified->providerReference ?: $locked->gateway_reference;
                $locked->save();
            });

            return redirect()->route('dashboard')->with('status', $verified->successful
                ? 'ShurjoPay payment verified successfully.'
                : 'ShurjoPay reports that this payment was not successful.');
        } catch (Throwable $exception) {
            report($exception);
            return redirect()->route('dashboard')->withErrors([
                'payment' => 'We could not verify this payment yet. Please contact billing support before retrying.',
            ]);
        }
    }
}
