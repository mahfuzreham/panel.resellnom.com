@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Payment methods</h1>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <div class="row g-4">
        <div class="col-lg-7"><div class="table-responsive"><table class="table table-striped align-middle">
            <thead><tr><th>Name</th><th>Type</th><th>Currencies</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>@forelse($methods as $method)<tr><td>{{ $method->name }}<br><small>{{ $method->instructions }}</small></td><td>Manual</td><td>{{ implode(', ', $method->currencies ?? []) }}</td><td>{{ ucfirst($method->status) }}</td><td><form method="POST" action="{{ route('admin.payment-methods.toggle',$method) }}">@csrf<button class="btn btn-sm btn-outline-secondary">{{ $method->status === 'active' ? 'Disable' : 'Enable' }}</button></form></td></tr>@empty<tr><td colspan="5">No payment methods configured.</td></tr>@endforelse</tbody>
        </table></div>{{ $methods->links() }}</div>
        <div class="col-lg-5"><form method="POST" action="{{ route('admin.payment-methods.store') }}" class="card card-body gap-3">@csrf
            <h2 class="h5">Add manual payment method</h2>
            <div><label class="form-label">Display name</label><input name="name" class="form-control" required placeholder="bKash Personal / Nagad"></div>
            <div><label class="form-label">Customer instructions</label><textarea name="instructions" class="form-control" rows="5" placeholder="Payment number, account type and payment steps"></textarea></div>
            <div><label class="form-label">Currencies (comma separated)</label><input name="currencies" class="form-control" value="BDT"></div>
            <div><label class="form-label">Sort order</label><input name="sort_order" type="number" class="form-control" value="0" min="0"></div>
            <div><label class="form-label">Status</label><select name="status" class="form-select"><option value="active">Active</option><option value="disabled">Disabled</option></select></div>
            <button class="btn btn-primary">Save payment method</button>
            <p class="small text-secondary mb-0">This release supports manual payment instructions and admin verification. Live gateway API credentials and callbacks are not enabled yet.</p>
        </form></div>
    </div>
</div>
@endsection
