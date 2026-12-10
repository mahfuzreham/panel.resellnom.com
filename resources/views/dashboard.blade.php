@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap"><div><h1>Welcome, {{ $user->name }}</h1><p class="muted">Your hosting business and billing overview.</p></div><div style="display:flex;gap:8px;flex-wrap:wrap"><a class="btn" href="{{ route('products.index') }}">Browse services</a>@if($isAdmin)<a class="btn btn-light" href="{{ route('admin.products.index') }}">Manage products</a><a class="btn btn-light" href="{{ route('admin.payments.index') }}">Review payments</a><a class="btn btn-light" href="{{ route('admin.payment-methods.index') }}">Payment methods</a><a class="btn btn-light" href="{{ route('admin.servers.index') }}">Hosting servers</a>@endif</div></div>
<section class="grid" style="margin:22px 0">
@foreach([['Products',$productCount],['Orders',$orderCount],['Unpaid invoices',$invoiceCount],['Active services',$serviceCount]] as [$label,$value])
<div class="card"><div class="muted">{{ $label }}</div><div style="font-size:30px;font-weight:900;margin-top:8px">{{ $value }}</div></div>
@endforeach
</section>
<section class="card"><h2>Recent invoices</h2><div style="overflow:auto"><table style="width:100%;border-collapse:collapse;text-align:left"><thead><tr><th style="padding:10px">Invoice</th>@if($isAdmin)<th>Customer</th>@endif<th>Status</th><th>Due date</th><th>Total</th><th>Action</th></tr></thead><tbody>
@forelse($recentInvoices as $invoice)<tr><td style="padding:10px">{{ $invoice->invoice_number }}</td>@if($isAdmin)<td>{{ $invoice->user?->name }}</td>@endif<td>{{ ucfirst($invoice->status) }}</td><td>{{ $invoice->due_date->format('Y-m-d') }}</td><td>{{ $invoice->currency }} {{ number_format((float)$invoice->total,2) }}</td><td>@if(!$isAdmin && in_array($invoice->status,['unpaid','partially_paid','overdue'],true))<a class="btn btn-sm" href="{{ route('payments.create',$invoice) }}">Pay now</a>@endif</td></tr>
@empty<tr><td colspan="{{ $isAdmin ? 6 : 5 }}" style="padding:12px" class="muted">No invoices yet.</td></tr>@endforelse
</tbody></table></div></section>
@if(!$isAdmin)
<section class="card" style="margin-top:18px">
<h2>Your hosting services</h2>
<p class="muted">cPanel access details are shown only to the account owner.</p>
@forelse($recentServices as $service)
<div style="padding:15px 0;border-top:1px solid #e5eaf1">
<div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap">
<div><strong>{{ $service->product?->name ?? 'Hosting service' }}</strong><div class="muted">{{ $service->domain ?: 'Domain not set' }}</div></div>
<div><strong>{{ ucfirst(str_replace('_',' ',$service->status)) }}</strong></div>
</div>
@if($service->status === 'active' && $service->server && $service->username)
<div style="margin-top:12px;padding:12px;background:#f8fafc;border-radius:9px">
<div><strong>cPanel URL:</strong> <a href="https://{{ preg_replace('/^https?:\/\//i','',$service->server->hostname) }}:2083" target="_blank" rel="noopener">Open cPanel</a></div>
<div><strong>Username:</strong> {{ $service->username }}</div>
@if(data_get($service->credentials, 'password'))
<details style="margin-top:8px"><summary style="cursor:pointer;font-weight:700">Show cPanel password</summary><p style="overflow-wrap:anywhere">{{ data_get($service->credentials, 'password') }}</p></details>
@endif
</div>
@elseif($service->status === 'provision_failed')
<p class="error">Provisioning needs attention. Please contact support.</p>
@elseif(in_array($service->status, ['pending','provisioning'], true))
<p class="muted">Your hosting account is being set up. This page will show the login details when provisioning completes.</p>
@endif
</div>
@empty
<p class="muted">No hosting services yet.</p>
@endforelse
</section>
@endif
@endsection
