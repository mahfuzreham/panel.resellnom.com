@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:760px">
    <h1 class="h3 mb-3">Pay invoice {{ $invoice->invoice_number }}</h1>
    <div class="alert alert-info">Outstanding balance: <strong>{{ $invoice->currency }} {{ number_format((float)$invoice->total - (float)$invoice->paid_total, 2) }}</strong></div>
    @if($methods->isEmpty())<div class="alert alert-warning">No payment methods are currently available. Please contact billing support.</div>@else
    <form method="POST" enctype="multipart/form-data" action="{{ route('payments.store', $invoice) }}" class="card card-body gap-3">
        @csrf
        <div><label class="form-label">Payment method</label><select name="payment_method_id" class="form-select" required>@foreach($methods as $method)<option value="{{ $method->id }}">{{ $method->name }}</option>@endforeach</select></div>
        @foreach($methods as $method)<div class="small text-secondary"><strong>{{ $method->name }} instructions:</strong><br>{{ $method->instructions }}</div>@endforeach
        <div><label class="form-label">Transaction ID / Reference</label><input name="transaction_id" class="form-control" maxlength="190" required value="{{ old('transaction_id') }}"></div>
        <div><label class="form-label">Amount ({{ $invoice->currency }})</label><input name="amount" type="number" min="0.01" max="{{ number_format((float)$invoice->total - (float)$invoice->paid_total, 2, '.', '') }}" step="0.01" class="form-control" required value="{{ old('amount', number_format((float)$invoice->total - (float)$invoice->paid_total, 2, '.', '')) }}"></div>
        <div><label class="form-label">Payment proof (optional, JPG/PNG/PDF/WebP, max 5 MB)</label><input type="file" name="proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.webp"></div>
        <div><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea></div>
        <button class="btn btn-primary">Submit payment for review</button>
    </form>@endif
</div>
@endsection
