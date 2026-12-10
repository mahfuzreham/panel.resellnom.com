@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Payment review</h1>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <div class="table-responsive"><table class="table table-striped align-middle">
        <thead><tr><th>Date</th><th>Client</th><th>Invoice</th><th>Method</th><th>Reference</th><th>Amount</th><th>Status</th><th>Review</th></tr></thead>
        <tbody>@forelse($submissions as $submission)@php($tx=$submission->transaction)
        <tr><td>{{ $submission->created_at->format('Y-m-d H:i') }}</td><td>{{ $tx->user->name }}<br><small>{{ $tx->user->email }}</small></td><td>{{ $tx->invoice?->invoice_number }}</td><td>{{ $tx->paymentMethod?->name }}</td><td>{{ $tx->transaction_id }}@if($submission->proof_path)<br><a href="{{ route('admin.payments.proof',$submission) }}">View proof</a>@endif</td><td>{{ $tx->currency }} {{ number_format((float)$tx->amount,2) }}</td><td>{{ ucfirst($submission->review_status) }}</td><td>
            @if($submission->review_status === 'pending')
            <form method="POST" action="{{ route('admin.payments.review',$submission) }}" class="d-flex flex-column gap-1">@csrf
                <input name="review_note" class="form-control form-control-sm" placeholder="Optional note">
                <button name="decision" value="approve" class="btn btn-sm btn-success">Approve</button>
                <button name="decision" value="reject" class="btn btn-sm btn-outline-danger">Reject</button>
            </form>
            @else{{ $submission->review_note }}@endif
        </td></tr>
        @empty<tr><td colspan="8" class="text-center">No payment submissions yet.</td></tr>@endforelse</tbody>
    </table></div>
    {{ $submissions->links() }}
</div>
@endsection
