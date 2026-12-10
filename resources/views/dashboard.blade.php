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
@endsection
