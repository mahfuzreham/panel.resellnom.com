@extends('layouts.app')
@section('title','Dashboard')
@section('content')
@if($isAdmin)
<div class="whmcs-dashboard">
 <div class="whmcs-primary">
  <div class="whmcs-heading"><div><div class="whmcs-kicker">RESELLNOM ADMINISTRATION</div><h1>Dashboard</h1><p>Welcome back, {{ $user->name }}. Here is your platform overview.</p></div><a class="btn" href="{{ route('admin.products.create') }}">＋ Create Product</a></div>
  <section class="whmcs-kpis">
   <a class="whmcs-kpi kpi-green" href="{{ route('admin.products.index') }}"><strong>{{ $productCount }}</strong><span>Total Products</span><i>▰</i></a>
   <a class="whmcs-kpi kpi-pink" href="{{ route('admin.payments.index') }}"><strong>{{ $pendingPayments }}</strong><span>Payments Waiting</span><i>▰</i></a>
   <a class="whmcs-kpi kpi-orange" href="{{ route('admin.payments.index') }}"><strong>{{ $pendingOrders }}</strong><span>Pending Orders</span><i>▰</i></a>
   <a class="whmcs-kpi kpi-cyan" href="{{ route('admin.servers.index') }}"><strong>{{ $pendingActions }}</strong><span>Pending Module Actions</span><i>▰</i></a>
  </section>
  <div class="whmcs-widget-grid">
   <section class="whmcs-panel system-overview">
    <header><strong>System Overview</strong><span>LIVE PLATFORM DATA</span></header>
    <div class="whmcs-legend"><span><i class="legend-orders"></i> Orders</span><span><i class="legend-payments"></i> Payments</span><span><i class="legend-services"></i> Active Services</span></div>
    <div class="whmcs-chart">
     <div class="chart-y"><span>100%</span><span>75%</span><span>50%</span><span>25%</span><span>0</span></div>
     <div class="chart-area"><div class="chart-grid-lines"><i></i><i></i><i></i><i></i><i></i></div><div class="chart-empty"><b>{{ $orderCount + $serviceCount }}</b><span>Recorded orders & active services</span></div><div class="chart-x"><span>Orders: {{ $orderCount }}</span><span>Active services: {{ $serviceCount }}</span></div></div>
    </div>
    <p class="whmcs-footnote">Summary counts are live database totals; historical chart series will be enabled with the reporting module.</p>
   </section>
   <section class="whmcs-panel automation-panel">
    <header><strong>Automation Overview</strong><span class="panel-refresh">⟳</span></header>
    <div class="automation-grid">
     <div><small>Invoices Created Today</small><b>{{ $invoicesToday }}</b></div>
     <div><small>Payments Captured Today</small><b>{{ $paymentsToday }}</b></div>
     <div><small>Overdue Invoices</small><b>{{ $overdueInvoices }}</b></div>
     <div><small>Provisioning Attention</small><b>{{ $failedServices }}</b></div>
    </div>
    <div class="automation-status"><span class="status status-pending">Scheduler integration pending</span><p>Recurring invoice generation, reminders and automatic suspension are not enabled yet.</p></div>
   </section>
   <section class="whmcs-panel billing-panel">
    <header><strong>Billing</strong><span>BDT</span></header>
    <div class="billing-grid"><div><b class="money-green">৳{{ number_format((float)$revenueToday,2) }}</b><small>Today</small></div><div><b class="money-orange">৳{{ number_format((float)$revenueMonth,2) }}</b><small>This Month</small></div><div><b class="money-pink">৳{{ number_format((float)$revenueYear,2) }}</b><small>This Year</small></div><div><b>৳{{ number_format((float)$revenueAll,2) }}</b><small>All Time</small></div></div>
   </section>
   <section class="whmcs-panel client-activity">
    <header><strong>Client Activity</strong><span>{{ $clientCount }} CLIENTS</span></header>
    <div class="activity-counts"><div><b>{{ $clientCount }}</b><small>Registered Clients</small></div><div><b>{{ $activeClients }}</b><small>Active Accounts</small></div></div>
    <p class="whmcs-footnote">Online presence tracking is not configured.</p>
   </section>
   <section class="whmcs-panel recent-invoices">
    <header><strong>Recent Invoices</strong><a href="{{ route('admin.clients.index') }}">Clients ↗</a></header>
    <div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th><th>Client</th><th>Status</th><th>Total</th></tr></thead><tbody>
    @forelse($recentInvoices as $invoice)<tr><td>{{ $invoice->invoice_number }}</td><td>{{ $invoice->user?->name }}</td><td><span class="status status-{{ $invoice->status }}">{{ ucfirst(str_replace('_',' ',$invoice->status)) }}</span></td><td>{{ $invoice->currency }} {{ number_format((float)$invoice->total,2) }}</td></tr>@empty<tr><td colspan="4" class="muted">No invoices found.</td></tr>@endforelse
    </tbody></table></div>
   </section>
  </div>
 </div>
 <aside class="whmcs-rightbar">
  <section class="right-widget"><header>↗ Shortcuts <span>⌃</span></header>
   <a href="{{ route('admin.clients.index') }}">♟ &nbsp; View Clients</a>
   <a href="{{ route('admin.products.create') }}">＋ &nbsp; Add New Product</a>
   <a href="{{ route('admin.products.index') }}">▣ &nbsp; Manage Products</a>
   <a href="{{ route('admin.payments.index') }}">⇄ &nbsp; Review Payments</a>
   <a href="{{ route('admin.servers.index') }}">▤ &nbsp; Manage Servers</a>
   <a href="{{ route('admin.payment-methods.index') }}">▧ &nbsp; Payment Gateways</a>
  </section>
  <section class="right-widget"><header>ⓘ System Information <span>⌃</span></header>
   <p><b>Product:</b> ResellNom Billing</p><p><b>Version:</b> {{ config('platform.version','RN 1.0.1') }}</p><p><b>Environment:</b> {{ app()->environment() }}</p><p><b>PHP:</b> {{ PHP_VERSION }}</p><p><b>Laravel:</b> {{ app()->version() }}</p>
  </section>
  <section class="right-widget"><header>⌕ Advanced Search <span>⌃</span></header>
   <form method="get" action="{{ route('admin.clients.index') }}"><label class="label">Clients</label><input class="field" name="q" placeholder="Client name, email or phone"><button class="btn" style="width:100%;margin-top:9px">Search Clients</button></form>
  </section>
  <section class="right-widget"><header>♟ Staff Online <span>⌃</span></header><p>{{ $user->name }} <small>(You)</small></p><small class="muted">Live staff presence is not enabled.</small></section>
 </aside>
</div>
@else
<div class="stack" style="justify-content:space-between;margin-bottom:22px"><div><p class="muted" style="font-weight:750;text-transform:uppercase;font-size:11px;letter-spacing:.08em;margin:0 0 7px">Account overview</p><h1>Welcome back, {{ $user->name }}</h1><p class="muted" style="margin:0">Manage your ResellNom services, orders and billing in one place.</p></div><a class="btn" href="{{ route('products.index') }}">＋ Browse services</a></div>
<section class="grid" style="margin:22px 0">@foreach([['Products',$productCount,'Available in catalog'],['Orders',$orderCount,'Your order history'],['Unpaid invoices',$invoiceCount,'Awaiting payment'],['Active services',$serviceCount,'Currently running']] as [$label,$value,$hint])<div class="card"><div class="muted" style="font-weight:750">{{ $label }}</div><div style="font-size:32px;font-weight:900;margin:7px 0">{{ $value }}</div><div class="muted" style="font-size:12px">{{ $hint }}</div></div>@endforeach</section>
<section class="card"><h2>Recent invoices</h2><div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th><th>Status</th><th>Due date</th><th>Total</th><th>Action</th></tr></thead><tbody>@forelse($recentInvoices as $invoice)<tr><td>{{ $invoice->invoice_number }}</td><td>{{ ucfirst($invoice->status) }}</td><td>{{ $invoice->due_date?->format('Y-m-d') ?? '—' }}</td><td>{{ $invoice->currency }} {{ number_format((float)$invoice->total,2) }}</td><td>@if(in_array($invoice->status,['unpaid','partially_paid','overdue'],true))<a class="btn btn-sm" href="{{ route('payments.create',$invoice) }}">Pay now</a>@else—@endif</td></tr>@empty<tr><td colspan="5" class="muted">No invoices yet.</td></tr>@endforelse</tbody></table></div></section>
<section class="card" style="margin-top:18px"><h2>Your hosting services</h2><p class="muted">Your cPanel credentials are private and visible only to you.</p>@forelse($recentServices as $service)<article style="padding:16px 0;border-top:1px solid var(--border)"><div class="stack" style="justify-content:space-between"><div><strong>{{ $service->product?->name ?? 'Hosting service' }}</strong><div class="muted">{{ $service->domain ?: 'Domain not set' }}</div></div><span class="status status-{{ $service->status }}">{{ ucfirst(str_replace('_',' ',$service->status)) }}</span></div>@if($service->status==='active' && $service->server && $service->username)<div style="margin-top:13px;padding:14px;background:var(--surface-2);border:1px solid var(--border);border-radius:8px"><a href="https://{{ preg_replace('/^https?:\\/\\//i','',$service->server->hostname) }}:2083" target="_blank" rel="noopener noreferrer">Open cPanel ↗</a><p>Username: <strong>{{ $service->username }}</strong></p>@if(data_get($service->credentials,'password'))<details><summary>Show cPanel password</summary><code>{{ data_get($service->credentials,'password') }}</code></details>@endif</div>@endif</article>@empty<p class="muted">You do not have any hosting services yet.</p>@endforelse</section>
@endif
@endsection