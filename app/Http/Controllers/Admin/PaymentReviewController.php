<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\PaymentSubmission;
use App\Services\Provisioning\PaidInvoiceProvisioner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentReviewController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()->role === 'admin', 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);
        $submissions = PaymentSubmission::with(['transaction.user', 'transaction.invoice', 'transaction.paymentMethod'])
            ->latest()->paginate(30);

        return view('admin.payments.index', compact('submissions'));
    }

    public function downloadProof(Request $request, PaymentSubmission $submission): StreamedResponse
    {
        $this->authorizeAdmin($request);
        abort_unless($submission->proof_path && Storage::disk('local')->exists($submission->proof_path), 404);

        return Storage::disk('local')->download($submission->proof_path);
    }

    public function review(Request $request, PaymentSubmission $submission, PaidInvoiceProvisioner $provisioner): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $data = $request->validate([
            'decision' => ['required', 'in:approve', 'reject'],
            'review_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $invoiceId = DB::transaction(function () use ($request, $submission, $data): int {
            $submission = PaymentSubmission::whereKey($submission->id)->lockForUpdate()->firstOrFail();
            abort_unless($submission->review_status === 'pending', 422, 'This payment has already been reviewed.');
            $transaction = $submission->transaction()->lockForUpdate()->firstOrFail();
            abort_unless($transaction->status === 'pending', 422, 'Transaction is not pending.');
            $invoice = Invoice::whereKey($transaction->invoice_id)->lockForUpdate()->firstOrFail();

            if ($data['decision'] === 'approve') {
                $newPaid = bcadd((string) $invoice->paid_total, (string) $transaction->amount, 2);
                abort_if(bccomp($newPaid, (string) $invoice->total, 2) > 0, 422, 'Approved payments would exceed invoice total.');
                $invoice->paid_total = $newPaid;
                $invoice->status = bccomp($newPaid, (string) $invoice->total, 2) >= 0 ? 'paid' : 'partially_paid';
                $invoice->save();
                $transaction->status = 'completed';
                $submission->review_status = 'approved';
            } else {
                $transaction->status = 'failed';
                $submission->review_status = 'rejected';
            }

            $transaction->verified_by = $request->user()->id;
            $transaction->verified_at = now();
            $transaction->save();
            $submission->reviewed_by = $request->user()->id;
            $submission->reviewed_at = now();
            $submission->review_note = $data['review_note'] ?? null;
            $submission->save();

            return $invoice->id;
        });

        $provisioner->dispatchIfPaid($invoiceId);
        $paidInvoice = Invoice::find($invoiceId);

        if ($paidInvoice && $paidInvoice->status === 'paid') {
            app(\App\Services\AffiliateCommissionService::class)->recordForPaidInvoice($paidInvoice);
        }

        return back()->with('status', 'Payment review saved.');
    }
}
