@extends('layouts.app')
@section('title','Payment review')
@section('content')
<div style="margin-bottom:20px"><p class="muted" style="font-weight:750;text-transform:uppercase;font-size:11px;letter-spacing:.08em;margin:0 0 7px">Billing administration</p><h1>Payment review</h1><p class="muted">Verify customer payment submissions and approve or reject each transaction.</p></div>
<div class="card"><div class="table-responsive"><table class="table"><thead><tr><th>Date</th><th>Client</th><th>Invoice</th><th>Method</th><th>Reference / proof</th><th>Amount</th><th>Status</th><th>Review</th></tr></thead>
<tbody>@forelse($submissions as $submission)@php($tx=$submission->transaction)
<tr><td>{{ $submission->created_at->format('Y-m-d H:i') }}</td><td><strong>{{ $tx->user->name }}</strong><br><small class="muted">{{ $tx->user->email }}</small></td><td>{{ $tx->invoice?->invoice_number ?? '—' }}</td><td>{{ $tx->paymentMethod?->name ?? '—' }}</td><td><code>{{ $tx->transaction_id }}</code>@if($submission->proof_path)<br><a href="{{ route('admin.payments.proof',$submission) }}" target="_blank" rel="noopener">View proof ↗</a>@endif</td><td><strong>{{ $tx->currency }} {{ number_format((float)$tx->amount,2) }}</strong></td><td><span class="status status-{{ $submission->review_status }}">{{ ucfirst($submission->review_status) }}</span></td><td>
@if($submission->review_status === 'pending')
<form method="POST" action="{{ route('admin.payments.review',$submission) }}" class="review-form">@csrf
<input name="review_note" class="form-control" placeholder="Optional review note" aria-label="Review note">
<div class="stack"><button name="decision" value="approve" class="btn btn-success btn-sm">Approve</button><button name="decision" value="reject" class="btn btn-outline-danger btn-sm">Reject</button></div>
</form>
@else<span class="muted">{{ $submission->review_note ?: 'Reviewed' }}</span>@endif
</td></tr>
@empty<tr><td colspan="8" class="text-center muted">No payment submissions waiting for review.</td></tr>@endforelse</tbody></table></div>
<div style="margin-top:12px">{{ $submissions->links() }}</div></div>
@endsection