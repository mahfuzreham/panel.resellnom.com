<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\PaymentMethod;
use App\Models\PaymentSubmission;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function create(Invoice $invoice): View
    {
        abort_unless($invoice->user_id === request()->user()->id, 404);
        abort_unless(in_array($invoice->status, ['unpaid','partially_paid','overdue'], true), 422);
        $methods = PaymentMethod::where('status', 'active')->where(function ($query) use ($invoice): void {
            $query->whereNull('currencies')->orWhereJsonContains('currencies', $invoice->currency);
        })->orderBy('sort_order')->get();
        return view('payments.create', compact('invoice', 'methods'));
    }

    public function store(Request $request, Invoice $invoice): RedirectResponse
    {
        abort_unless($invoice->user_id === $request->user()->id, 404);
        abort_unless(in_array($invoice->status, ['unpaid','partially_paid','overdue'], true), 422);
        $data = $request->validate([
            'payment_method_id' => ['required','integer','exists:payment_methods,id'],
            'transaction_id' => ['required','string','max:190'],
            'amount' => ['required','numeric','gt:0','max:9999999999999999','regex:/^\\d{1,16}(?:\\.\\d{1,2})?$/'],
            'proof' => ['nullable','file','mimes:jpg,jpeg,png,pdf,webp','max:5120'],
            'notes' => ['nullable','string','max:1000'],
        ]);
        $method = PaymentMethod::where('adapter', 'manual')->where('status','active')->where(function ($query) use ($invoice): void {
            $query->whereNull('currencies')->orWhereJsonContains('currencies', $invoice->currency);
        })->findOrFail($data['payment_method_id']);

        DB::transaction(function () use ($request, $invoice, $method, $data): void {
            $lockedInvoice = Invoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($lockedInvoice->status, ['unpaid','partially_paid','overdue'], true), 422);
            $remaining = bcsub((string) $lockedInvoice->total, (string) $lockedInvoice->paid_total, 2);
            abort_if(bccomp((string) $data['amount'], $remaining, 2) > 0, 422, 'Payment amount cannot exceed the invoice balance.');
            $transaction = Transaction::create([
                'user_id' => $request->user()->id,
                'invoice_id' => $invoice->id,
                'payment_method_id' => $method->id,
                'transaction_id' => $data['transaction_id'],
                'amount' => $data['amount'],
                'currency' => $lockedInvoice->currency,
                'status' => 'pending',
                'source' => 'manual',
                'idempotency_key' => (string) Str::uuid(),
                'notes' => $data['notes'] ?? null,
            ]);
            $proofPath = $request->file('proof')?->store('payment-proofs', 'local');
            PaymentSubmission::create([
                'transaction_id' => $transaction->id,
                'proof_path' => $proofPath,
            ]);
        });

        return redirect()->route('dashboard')->with('status', 'Payment submitted. It will be reviewed by the billing team.');
    }
}
