@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Payment methods</h1>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="row g-4">
        <div class="col-lg-7"><div class="table-responsive"><table class="table table-striped align-middle">
            <thead><tr><th>Name</th><th>Adapter</th><th>Currencies</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>@forelse($methods as $method)<tr><td>{{ $method->name }}<br><small>{{ $method->adapter === 'manual' ? $method->instructions : 'Merchant credentials stored encrypted' }}</small></td><td>{{ ucfirst($method->adapter) }}</td><td>{{ implode(', ', $method->currencies ?? []) }}</td><td>{{ ucfirst($method->status) }}</td><td><form method="POST" action="{{ route('admin.payment-methods.toggle',$method) }}">@csrf<button class="btn btn-sm btn-outline-secondary">{{ $method->status === 'active' ? 'Disable' : 'Enable' }}</button></form></td></tr>@empty<tr><td colspan="5">No payment methods configured.</td></tr>@endforelse</tbody>
        </table></div>{{ $methods->links() }}</div>
        <div class="col-lg-5">
            <form method="POST" action="{{ route('admin.payment-methods.store') }}" class="card card-body gap-3">@csrf
                <h2 class="h5">Add payment method</h2>
                <div><label class="form-label">Method type</label><select name="adapter" id="gateway-adapter" class="form-select" required><option value="manual">Manual payment</option><option value="shurjopay">ShurjoPay API</option></select></div>
                <div><label class="form-label">Display name</label><input name="name" class="form-control" required placeholder="ShurjoPay / bKash Personal"></div>
                <div id="manual-fields"><label class="form-label">Customer instructions</label><textarea name="instructions" class="form-control" rows="4" placeholder="Payment number and instructions"></textarea></div>
                <div><label class="form-label">Currencies (comma separated)</label><input name="currencies" class="form-control" value="BDT" required></div>
                <div id="shurjopay-fields" class="border rounded p-3 d-none">
                    <h3 class="h6">ShurjoPay merchant credentials</h3>
                    <div class="mb-2"><label class="form-label">Environment</label><select name="credentials[environment]" class="form-select"><option value="sandbox">Sandbox / Test</option><option value="live">Live / Production</option></select></div>
                    <div class="mb-2"><label class="form-label">Store username</label><input name="credentials[username]" class="form-control" autocomplete="off"></div>
                    <div class="mb-2"><label class="form-label">Store password</label><input name="credentials[password]" type="password" class="form-control" autocomplete="new-password"></div>
                    <div class="mb-2"><label class="form-label">Store prefix (max 5 chars)</label><input name="credentials[prefix]" class="form-control" maxlength="5"></div>
                    <div class="mb-2"><label class="form-label">Customer address</label><input name="credentials[customer_address]" class="form-control" value="Bangladesh"></div>
                    <div class="mb-2"><label class="form-label">Customer city</label><input name="credentials[customer_city]" class="form-control" value="Dhaka"></div>
                    <div><label class="form-label">Post code</label><input name="credentials[customer_post_code]" class="form-control" value="1200"></div>
                    <p class="small text-secondary mt-2 mb-0">Credentials are encrypted in the database. Use the sandbox credentials issued by ShurjoPay for testing. BDT/USD only.</p>
                </div>
                <div><label class="form-label">Sort order</label><input name="sort_order" type="number" class="form-control" value="0" min="0"></div>
                <div><label class="form-label">Status</label><select name="status" class="form-select"><option value="disabled">Disabled</option><option value="active">Active</option></select></div>
                <button class="btn btn-primary">Save payment method</button>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const type = document.getElementById('gateway-adapter');
    const manual = document.getElementById('manual-fields');
    const shurjo = document.getElementById('shurjopay-fields');
    function toggleFields() {
        const isShurjo = type.value === 'shurjopay';
        shurjo.classList.toggle('d-none', !isShurjo);
        manual.classList.toggle('d-none', isShurjo);
        shurjo.querySelectorAll('input,select').forEach(el => el.required = isShurjo && ['credentials[username]','credentials[password]','credentials[prefix]','credentials[environment]'].includes(el.name));
    }
    type.addEventListener('change', toggleFields);
    toggleFields();
});
</script>
@endsection
