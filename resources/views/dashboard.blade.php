@extends('layouts.app')
@section('title','Dashboard')
@section('content')
@if($isAdmin)
<div class="admin-page-heading">
 <div><p style="font-size:11px;font-weight:850;letter-spacing:.1em;text-transform:uppercase">ResellNom · Admin Center</p><h1>Good day, {{ $user->name }}</h1><p>Here is what is happening across your hosting and billing platform.</p></div>
 <a class="btn" href="{{ route('admin.products.create') }}">＋ Create product</a>
</div>
@else
<div class="stack" style="justify-content:space-between;margin-bottom:22px">
 <div><p class="muted" style="font-weight:750;text-transform:uppercase;font-size:11px;letter-spacing:.08em;margin:0 0 7px">Account overview</p><h1>Welcome back, {{ $user->name }}</h1><p class="muted" style="margin:0">Manage your ResellNom services, orders and billing in one place.</p></div>
 <div class="stack"><a class="btn" href="{{ route('products.index') }}">＋ Browse services</a></div>
</div>
@endif
<section class="grid" style="margin:22px 0">
@foreach($isAdmin ? [['Products',$productCount,'Total products in catalog','▣'],['Orders',$orderCount,'Orders received','▤'],['Unpaid invoices',$invoiceCount,'Awaiting payment','৳'],['Active services',$serviceCount,'Currently provisioned','◈']] : [['Products',$productCount,'Available in catalog','▣'],['Orders',$orderCount,'Your order history','▤'],['Unpaid invoices',$invoiceCount,'Awaiting payment','৳'],['Active services',$serviceCount,'Currently running','◈']] as [$label,$value,$hint,$symbol])
<div class="card"><div class="stack" style="justify-content:space-between"><div class="muted" style="font-weight:750">{{ $label }}</div><span style="font-size:20px;color:var(--brand)">{{ $symbol }}</span></div><div style="font-size:32px;font-weight:900;letter-spacing:-1px;margin:7px 0">{{ $value }}</div><div class="muted" style="font-size:12px">{{ $hint }}</div></div>
@endforeach
</section>
@if($isAdmin)
<section class="grid" style="grid-template-columns:repeat(auto-fit,minmax(190px,1fr));margin:0 0 22px">
 <a class="card" href="{{ route('admin.products.index') }}" style="text-decoration:none"><strong>▣ Products & services</strong><p class="muted" style="margin:6px 0 0;font-size:12px">Manage plans, pricing and provisioning.</p></a>
 <a class="card" href="{{ route('admin.payments.index') }}" style="text-decoration:none"><strong>⇄ Payment review</strong><p class="muted" style="margin:6px 0 0;font-size:12px">Approve or reject manual payments.</p></a>
 <a class="card" href="{{ route('admin.payment-methods.index') }}" style="text-decoration:none"><strong>▤ Payment gateways</strong><p class="muted" style="margin:6px 0 0;font-size:12px">Configure payment methods.</p></a>
 <a class="card" href="{{ route('admin.servers.index') }}" style="text-decoration:none"><strong>▤ Hosting servers</strong><p class="muted" style="margin:6px 0 0;font-size:12px">Connect and monitor WHM nodes.</p></a>
</section>
@endif
<section class="card">
 <div class="stack" style="justify-content:space-between;margin-bottom:14px"><div><h2 style="margin:0">Recent invoices</h2><p class="muted" style="margin:5px 0 0">Track payment status and outstanding balances.</p></div></div>
 <div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th>@if($isAdmin)<th>Customer</th>@endif<th>Status</th><th>Due date</th><th>Total</th><th>Action</th></tr></thead><tbody>
 @forelse($recentInvoices as $invoice)
 <tr><td><strong>{{ $invoice->invoice_number }}</strong></td>@if($isAdmin)<td>{{ $invoice->user?->name }}</td>@endif<td><span class="status status-{{ $invoice->status }}">{{ ucfirst(str_replace('_',' ',$invoice->status)) }}</span></td><td>{{ $invoice->due_date?->format('Y-m-d') ?? '—' }}</td><td><strong>{{ $invoice->currency }} {{ number_format((float)$invoice->total,2) }}</strong></td><td>@if(!$isAdmin && in_array($invoice->status,['unpaid','partially_paid','overdue'],true))<a class="btn btn-sm" href="{{ route('payments.create',$invoice) }}">Pay now</a>@else<span class="muted">—</span>@endif</td></tr>
 @empty<tr><td colspan="{{ $isAdmin ? 6 : 5 }}" class="text-center muted">No invoices yet. Your invoices will appear here.</td></tr>@endforelse
 </tbody></table></div>
</section>
@if(!$isAdmin)
<section class="card" style="margin-top:18px">
 <h2>Your hosting services</h2><p class="muted">Your cPanel credentials are private and visible only to you.</p>
 @forelse($recentServices as $service)
 <article style="padding:16px 0;border-top:1px solid var(--border)">
  <div class="stack" style="justify-content:space-between">
   <div><strong>{{ $service->product?->name ?? 'Hosting service' }}</strong><div class="muted">{{ $service->domain ?: 'Domain not set' }}</div></div>
   <span class="status status-{{ $service->status }}">{{ ucfirst(str_replace('_',' ',$service->status)) }}</span>
  </div>
  @if($service->status === 'active' && $service->server && $service->username)
  <div style="margin-top:13px;padding:14px;background:var(--surface-2);border:1px solid var(--border);border-radius:12px">
   <div class="stack"><strong>cPanel access</strong><a href="https://{{ preg_replace('/^https?:\\/\\//i','',$service->server->hostname) }}:2083" target="_blank" rel="noopener noreferrer">Open cPanel ↗</a></div>
   <p style="margin:9px 0 3px"><span class="muted">Username:</span> <strong>{{ $service->username }}</strong></p>
   @if(data_get($service->credentials, 'password'))
   <details style="margin-top:8px"><summary style="cursor:pointer;font-weight:750">Show cPanel password</summary><div class="stack" style="margin-top:8px"><code id="cpanel-password-{{ $service->id }}" style="overflow-wrap:anywhere">{{ data_get($service->credentials, 'password') }}</code><button class="btn btn-sm btn-light" type="button" onclick="navigator.clipboard.writeText(document.getElementById('cpanel-password-{{ $service->id }}').textContent).then(()=>this.textContent='Copied')">Copy</button></div></details>
   @endif
  </div>
  @elseif($service->status === 'provision_failed')
  <p class="error" style="margin:10px 0 0">Provisioning needs attention. Please contact support.</p>
  @elseif(in_array($service->status, ['pending','provisioning'], true))
  <p class="muted" style="margin:10px 0 0">Your hosting account is being set up. Login details will appear here when provisioning completes.</p>
  @endif
 </article>
 @empty<p class="muted">You do not have any hosting services yet. Browse the catalog to get started.</p>@endforelse
</section>
@endif
@endsection