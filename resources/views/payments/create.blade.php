@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:760px">
    <h1 class="h3 mb-3">Pay invoice {{ $invoice->invoice_number }}</h1>
    <div class="alert alert-info">Outstanding balance: <strong>{{ $invoice->currency }} {{ number_format((float)$invoice->total - (float)$invoice->paid_total, 2) }}</strong></div>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @if($methods->isEmpty())<div class="alert alert-warning">No payment methods are currently available. Please contact billing support.</div>@endif
    @foreach($methods as $method)
        @if($method->adapter === 'stripe')
            <form method="POST" action="{{ route('payments.stripe.checkout', [$invoice, $method]) }}" class="card card-body gap-3 mb-3">
                @csrf
                <h2 class="h5 mb-0">{{ $method->name }}</h2>
                <p class="small text-secondary mb-0">Secure card payment hosted by Stripe. Your card details are entered on Stripe and are never stored by ResellNom.</p>
                <button class="btn btn-primary">Pay securely with Stripe</button>
            </form>
        @elseif($method->adapter === 'shurjopay')
            <form method="POST" action="{{ route('payments.shurjopay.checkout', [$invoice, $method]) }}" class="card card-body gap-3 mb-3">
                @csrf
                <h2 class="h5 mb-0">{{ $method->name }}</h2>
                <p class="small text-secondary mb-0">Secure online payment through ShurjoPay. You will be redirected to the provider's checkout page.</p>
                <div><label class="form-label">Mobile number</label><input name="phone" class="form-control" required maxlength="40" value="{{ old('phone', auth()->user()->phone) }}" placeholder="01XXXXXXXXX"></div>
                <button class="btn btn-primary">Pay with ShurjoPay</button>
            </form>
        @else
            <form method="POST" enctype="multipart/form-data" action="{{ route('payments.store', $invoice) }}" class="card card-body gap-3 mb-3">
                @csrf
                <h2 class="h5 mb-0">{{ $method->name }}</h2>
                <p class="small text-secondary mb-0">{{ $method->instructions }}</p>
                <input type="hidden" name="payment_method_id" value="{{ $method->id }}">
                <div><label class="form-label">Transaction ID / Reference</label><input name="transaction_id" class="form-control" maxlength="190" required value="{{ old('transaction_id') }}"></div>
                <div><label class="form-label">Amount ({{ $invoice->currency }})</label><input name="amount" type="number" min="0.01" max="{{ number_format((float)$invoice->total - (float)$invoice->paid_total, 2, '.', '') }}" step="0.01" class="form-control" required value="{{ number_format((float)$invoice->total - (float)$invoice->paid_total, 2, '.', '') }}"></div>
                <div><label class="form-label">Payment proof (optional, JPG/PNG/PDF/WebP, max 5 MB)</label><input type="file" name="proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.webp"></div>
                <div><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea></div>
                <button class="btn btn-outline-primary">Submit manual payment for review</button>
            </form>
        @endif
    @endforeach
</div>
@endsection
