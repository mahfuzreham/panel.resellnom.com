<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Payments\GatewayManager;
use App\Services\Provisioning\PaidInvoiceProvisioner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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
        abort_unless(in_array($invoice->currency, ['BDT', 'USD'], true), 422, 'ShurjoPay supports BDT and USD invoices only.');
        $data = $request->validate(['phone' => ['required', 'string', 'max:40']]);

        $transaction = DB::transaction(function () use ($request, $invoice, $paymentMethod, $data): Transaction {
            $locked = Invoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['unpaid', 'partially_paid', 'overdue'], true), 422);
            $remaining = bcsub((string) $locked->total, (string) $locked->paid_total, 2);
            abort_if(bccomp($remaining, '0.00', 2) <= 0, 422, 'This invoice has no outstanding balance.');
            abort_if(
                Transaction::where('invoice_id', $locked->id)->where('status', 'pending')->exists(),
                422,
                'A payment is already awaiting verification for this invoice.'
            );

            return Transaction::create([
                'user_id' => $request->user()->id,
                'invoice_id' => $locked->id,
                'payment_method_id' => $paymentMethod->id,
                'transaction_id' => 'RN'.now()->format('ymd').Str::upper(Str::random(12)),
                'amount' => $remaining,
                'currency' => $locked->currency,
                'status' => 'pending',
                'source' => 'gateway',
                'idempotency_key' => (string) Str::uuid(),
                'notes' => $data['phone'],
            ]);
        });

        try {
            $checkout = $gateways->forMethod($paymentMethod)->createCheckout($transaction, $paymentMethod);
            abort_unless($checkout->providerReference, 502, 'ShurjoPay did not return a payment reference.');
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

    /**
     * Verify provider callback/IPN with ShurjoPay before changing any invoice balance.
     *
     * @return array{transaction: Transaction, successful: bool, already_completed: bool}
     */
    private function verifyAndApply(Request $request, GatewayManager $gateways, PaidInvoiceProvisioner $provisioner): array
    {
        $providerOrderId = $request->input('order_id', $request->query('order_id'));
        if (! is_string($providerOrderId) || $providerOrderId === '' || strlen($providerOrderId) > 190) {
            throw new RuntimeException('ShurjoPay callback did not contain a valid order ID.');
        }

        $transaction = Transaction::with(['invoice', 'paymentMethod'])
            ->where('source', 'gateway')
            ->where('gateway_reference', $providerOrderId)
            ->first();

        if (! $transaction || ! $transaction->invoice || ! $transaction->paymentMethod) {
            throw new RuntimeException('Payment record could not be found.');
        }

        if ($transaction->status === 'completed') {
            $provisioner->dispatchIfPaid((int) $transaction->invoice_id);

            return ['transaction' => $transaction, 'successful' => true, 'already_completed' => true];
        }

        $verified = $gateways->forMethod($transaction->paymentMethod)
            ->verifyCallback($request, $transaction->paymentMethod);

        DB::transaction(function () use ($transaction, $verified): void {
            $locked = Transaction::whereKey($transaction->id)->lockForUpdate()->firstOrFail();
            if ($locked->status === 'completed') {
                return;
            }

            abort_unless($locked->status === 'pending', 422, 'This payment is no longer pending.');
            abort_unless(hash_equals($locked->transaction_id, $verified->transactionReference), 422, 'Payment reference mismatch.');

            if (! $verified->successful) {
                if ($verified->final) {
                    $locked->status = 'failed';
                    $locked->verified_at = now();
                    $locked->save();
                }

                return;
            }

            abort_unless(hash_equals((string) $locked->gateway_reference, (string) $verified->providerReference), 422, 'ShurjoPay order reference mismatch.');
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
            $locked->save();
        });

        if ($verified->successful) {
            $provisioner->dispatchIfPaid((int) $transaction->invoice_id);
            $paidInvoice = Invoice::find($transaction->invoice_id);
            if ($paidInvoice && $paidInvoice->status === 'paid') {
                app(\App\Services\AffiliateCommissionService::class)->recordForPaidInvoice($paidInvoice);
            }
        }

        return [
            'transaction' => $transaction->fresh(['invoice']),
            'successful' => $verified->successful,
            'already_completed' => false,
        ];
    }

    public function callback(Request $request, GatewayManager $gateways, PaidInvoiceProvisioner $provisioner): RedirectResponse
    {
        try {
            $result = $this->verifyAndApply($request, $gateways, $provisioner);

            return redirect()->route('dashboard')->with('status', $result['successful']
                ? 'ShurjoPay payment verified successfully.'
                : ($result['transaction']->fresh()->status === 'pending'
                    ? 'ShurjoPay payment is still being processed. Billing will update the invoice after verification.'
                    : 'ShurjoPay reports that this payment was not successful.'));
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('dashboard')->withErrors([
                'payment' => 'We could not verify this payment yet. Please contact billing support before retrying.',
            ]);
        }
    }

    public function ipn(Request $request, GatewayManager $gateways, PaidInvoiceProvisioner $provisioner): Response
    {
        try {
            $result = $this->verifyAndApply($request, $gateways, $provisioner);
            if (! $result['successful'] && $result['transaction']->fresh()->status === 'pending') {
                return response('Verification pending', 503);
            }

            return response('OK', 200);
        } catch (Throwable $exception) {
            report($exception);

            return response('Verification pending', 503);
        }
    }
}
