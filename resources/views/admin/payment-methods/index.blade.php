@extends('layouts.app')
@section('title','Payment methods')
@section('content')
<div style="margin-bottom:20px"><p class="muted" style="font-weight:750;text-transform:uppercase;font-size:11px;letter-spacing:.08em;margin:0 0 7px">Billing configuration</p><h1>Payment methods</h1><p class="muted">Configure manual payment instructions and online gateway credentials.</p></div>
<div class="row g-4">
 <section class="card"><h2>Configured methods</h2><div class="table-responsive"><table class="table"><thead><tr><th>Name</th><th>Adapter</th><th>Currencies</th><th>Status</th><th>Action</th></tr></thead>
 <tbody>@forelse($methods as $method)<tr><td><strong>{{ $method->name }}</strong><br><small class="muted">{{ $method->adapter === 'manual' ? $method->instructions : 'Merchant credentials stored encrypted' }}</small></td><td>{{ ucfirst($method->adapter) }}</td><td>{{ implode(', ', $method->currencies ?? []) }}</td><td><span class="status status-{{ $method->status }}">{{ ucfirst($method->status) }}</span></td><td><form method="POST" action="{{ route('admin.payment-methods.toggle',$method) }}">@csrf<button class="btn btn-sm btn-light">{{ $method->status === 'active' ? 'Disable' : 'Enable' }}</button></form></td></tr>@empty<tr><td colspan="5" class="text-center muted">No payment methods configured.</td></tr>@endforelse</tbody></table></div>{{ $methods->links() }}</section>
 <section class="card"><form method="POST" action="{{ route('admin.payment-methods.store') }}" class="gateway-form">@csrf<h2>Add payment method</h2>
 <div><label class="form-label">Method type</label><select name="adapter" id="gateway-adapter" class="form-select" required><option value="manual">Manual payment</option><option value="shurjopay">ShurjoPay API</option><option value="stripe">Stripe Checkout</option></select></div>
 <div><label class="form-label">Display name</label><input name="name" class="form-control" required placeholder="Stripe / ShurjoPay / bKash"></div>
 <div id="manual-fields"><label class="form-label">Customer instructions</label><textarea name="instructions" class="form-control" rows="4" placeholder="Payment number and instructions"></textarea></div>
 <div><label class="form-label">Currencies (comma separated)</label><input name="currencies" class="form-control" value="USD" required></div>
 <div id="stripe-fields" class="border rounded p-3 d-none"><h3 class="h5">Stripe credentials</h3>
 <div class="mb-2"><label class="form-label">Secret key (sk_test_... or sk_live_...)</label><input name="credentials[secret_key]" type="password" class="form-control" autocomplete="new-password"></div>
 <div class="mb-2"><label class="form-label">Webhook signing secret (whsec_...)</label><input name="credentials[webhook_secret]" type="password" class="form-control" autocomplete="new-password"></div>
 <p class="small muted mb-0">Both values are encrypted at rest. Never use a publishable key here. Configure the webhook URL shown in the Stripe setup guide. Only activate after a successful test webhook.</p></div>
 <div id="shurjopay-fields" class="border rounded p-3 d-none"><h3 class="h5">ShurjoPay credentials</h3>
 <div class="mb-2"><label class="form-label">Environment</label><select name="credentials[environment]" class="form-select"><option value="sandbox">Sandbox / Test</option><option value="live">Live / Production</option></select></div>
 <div class="mb-2"><label class="form-label">Store username</label><input name="credentials[username]" class="form-control" autocomplete="off"></div>
 <div class="mb-2"><label class="form-label">Store password</label><input name="credentials[password]" type="password" class="form-control" autocomplete="new-password"></div>
 <div class="mb-2"><label class="form-label">Store prefix (max 5 chars)</label><input name="credentials[prefix]" class="form-control" maxlength="5"></div>
 <div class="mb-2"><label class="form-label">Customer address</label><input name="credentials[customer_address]" class="form-control" value="Bangladesh"></div>
 <div class="mb-2"><label class="form-label">Customer city</label><input name="credentials[customer_city]" class="form-control" value="Dhaka"></div>
 <div><label class="form-label">Post code</label><input name="credentials[customer_post_code]" class="form-control" value="1200"></div>
 <p class="small muted" style="margin:10px 0 0">Credentials are encrypted in the database. Use sandbox credentials for testing. BDT/USD only.</p></div>
 <div><label class="form-label">Sort order</label><input name="sort_order" type="number" class="form-control" value="0" min="0"></div>
 <div><label class="form-label">Status</label><select name="status" class="form-select"><option value="disabled">Disabled</option><option value="active">Active</option></select></div>
 <button class="btn" type="submit">Save payment method</button>
 </form></section>
</div>
<script>
document.addEventListener('DOMContentLoaded',function(){
 const type=document.getElementById('gateway-adapter'),manual=document.getElementById('manual-fields'),stripe=document.getElementById('stripe-fields'),shurjo=document.getElementById('shurjopay-fields');
 if(!type||!manual||!stripe||!shurjo)return;
 function toggleFields(){
  const selected=type.value;
  manual.classList.toggle('d-none',selected!=='manual');
  stripe.classList.toggle('d-none',selected!=='stripe');
  shurjo.classList.toggle('d-none',selected!=='shurjopay');
  stripe.querySelectorAll('input').forEach(el=>el.required=selected==='stripe');
  shurjo.querySelectorAll('input,select').forEach(el=>el.required=selected==='shurjopay'&&['credentials[username]','credentials[password]','credentials[prefix]','credentials[environment]'].includes(el.name));
 }
 type.addEventListener('change',toggleFields);toggleFields();
});
</script>
@endsection
