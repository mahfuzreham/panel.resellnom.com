<?php

namespace App\\Http\\Controllers\\Admin;

use App\\Http\\Controllers\\Controller;
use App\\Models\\Invoice;
use App\\Models\\PaymentSubmission;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;\nuse Illuminate\\Support\\Facades\\Storage;\nuse Symfony\\Component\\HttpFoundation\\StreamedResponse;
use Illuminate\\View\\View;

class PaymentReviewController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()->role === 'admin', 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);
        $submissions = PaymentSubmission::with(['transaction.user','transaction.invoice','transaction.paymentMethod'])
            ->latest()->paginate(30);
        return view('admin.payments.index', compact('submissions'));
    }

    public function downloadProof(Request $request, PaymentSubmission $submission): StreamedResponse
    {
        $this->authorizeAdmin($request);
        abort_unless($submission->proof_path && Storage::disk('local')->exists($submission->proof_path), 404);
        return Storage::disk('local')->download($submission->proof_path);
    }

    public function review(Request $request, PaymentSubmission $submission): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $data = $request->validate([
            'decision' => ['required','in:approve,reject'],
            'review_note' => ['nullable','string','max:1000'],
        ]);

        DB::transaction(function () use ($request, $submission, $data): void {
            $submission = PaymentSubmission::whereKey($submission->id)->lockForUpdate()->firstOrFail();
            abort_unless($submission->review_status === 'pending', 422, 'This payment has already been reviewed.');
            $transaction = $submission->transaction()->lockForUpdate()->firstOrFail();
            abort_unless($transaction->status === 'pending', 422, 'Transaction is not pending.');
            $invoice = Invoice::whereKey($transaction->invoice_id)->lockForUpdate()->firstOrFail();

            if ($data['decision'] === 'approve') {
                $newPaid = (float)$invoice->paid_total + (float)$transaction->amount;
                abort_if($newPaid > (float)$invoice->total, 422, 'Approved payments would exceed invoice total.');
                $invoice->paid_total = number_format($newPaid, 2, '.', '');
                $invoice->status = $newPaid >= (float)$invoice->total ? 'paid' : 'partially_paid';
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
        });

        return back()->with('status', 'Payment review saved.');
    }
}
