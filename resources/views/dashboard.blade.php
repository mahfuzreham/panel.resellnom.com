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
<style>
.client-dash{--cd-purple:#5126d8;--cd-ink:#111827;--cd-muted:#52617d;--cd-line:#e5e7f2;max-width:1500px;margin:0 auto;color:var(--cd-ink)}
.client-welcome{display:flex;align-items:center;justify-content:space-between;gap:16px;margin:2px 0 22px}
.client-welcome h1{font-size:28px;font-weight:800;margin:0 0 6px;color:#101426;letter-spacing:-.04em}
.client-welcome p{margin:0;color:#52617d;font-size:15px}
.client-order{background:linear-gradient(120deg,#5126d8,#642de4);border-color:#5126d8;border-radius:11px;padding:12px 18px;box-shadow:0 5px 14px #5126d82b}
.client-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:20px}
.client-stat{min-height:138px;border:1px solid var(--cd-line);border-radius:15px;padding:19px 20px;background:#fff;display:flex;align-items:center;gap:15px;min-width:0;box-shadow:0 5px 20px rgba(42,34,95,.045)}
.client-stat:nth-child(1){background:linear-gradient(135deg,#f7f1ff,#fff)}
.client-stat:nth-child(2){background:linear-gradient(135deg,#f0f6ff,#fff)}
.client-stat:nth-child(3){background:linear-gradient(135deg,#effbf5,#fff)}
.client-stat:nth-child(4){background:linear-gradient(135deg,#fff7ef,#fff)}
.client-stat-icon{width:65px;height:65px;flex:0 0 65px;border-radius:20px;background:#eadcff;color:#5425d5;display:grid;place-items:center;font-size:29px}
.client-stat:nth-child(2) .client-stat-icon{background:#dcecff;color:#1768d9}
.client-stat:nth-child(3) .client-stat-icon{background:#d8f5e5;color:#15934c}
.client-stat:nth-child(4) .client-stat-icon{background:#ffead7;color:#e66a12}
.client-stat strong{display:block;font-size:25px;line-height:1.15;color:#111827;font-weight:850}
.client-stat span{display:block;color:#52617d;font-size:14px;margin-top:4px}
.client-stat a{display:inline-block;margin-top:9px;font-size:13px;font-weight:750;text-decoration:none;color:var(--cd-purple)}
.client-stat:nth-child(2) a{color:#1768d9}.client-stat:nth-child(3) a{color:#15934c}.client-stat:nth-child(4) a{color:#e66a12}
.client-columns{display:grid;grid-template-columns:minmax(0,1.65fr) minmax(300px,.9fr);gap:18px;align-items:start}
.client-panel{background:#fff;border:1px solid var(--cd-line);border-radius:15px;padding:17px;margin-bottom:18px;box-shadow:0 5px 20px rgba(42,34,95,.045);min-width:0}
.client-panel-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:15px}
.client-panel-title{display:flex;align-items:center;gap:10px}
.client-panel-icon{width:29px;height:29px;border-radius:9px;background:#f0eaff;color:#5528d6;display:grid;place-items:center;font-size:17px}
.client-panel-head h2{font-size:18px;font-weight:800;margin:0;color:#111827;letter-spacing:-.025em}
.client-panel-head>a{font-size:13px;font-weight:750;color:var(--cd-purple);text-decoration:none}
.client-service{display:flex;align-items:center;gap:13px;padding:13px 12px;border:1px solid var(--cd-line);border-radius:11px;margin-top:9px;min-width:0;min-height:79px}
.client-service-icon{width:45px;height:45px;flex:0 0 45px;border-radius:50%;display:grid;place-items:center;background:#f0eaff;color:#5528d6;font-size:20px}
.client-service-main{min-width:0;flex:1}
.client-service-main strong{display:block;font-size:14px;color:#111827;font-weight:800}
.client-service-main small{display:block;color:#52617d;font-size:12px;overflow-wrap:anywhere;margin-top:2px}
.client-service-due{font-size:12px;color:#52617d;white-space:nowrap;min-width:132px}
.client-pill{display:inline-flex;padding:6px 11px;border-radius:99px;background:#d9f7e5;color:#087b39;font-size:11px;font-weight:800;white-space:nowrap}
.client-manage{border:1px solid #d7dcec;border-radius:8px;padding:8px 11px;background:#fff;color:#111827;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap}
.client-account-row{display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid #edf0f5;font-size:13px}
.client-account-row:last-of-type{border:0}
.client-account-row span{color:#52617d}
.client-account-row strong{text-align:right;color:#111827;overflow-wrap:anywhere;font-weight:700}
.client-outline{display:block;text-align:center;border:1px solid #6b43e8;color:#5126d8!important;border-radius:9px;padding:11px;text-decoration:none;font-weight:750;font-size:13px;margin-top:14px;background:#faf8ff}
.client-invoices{width:100%;border-collapse:collapse;font-size:13px}
.client-invoices th{text-align:left;padding:11px 10px;background:#f7f8fc;color:#52617d;font-size:11px;text-transform:none;font-weight:750;white-space:nowrap}
.client-invoices td{padding:12px 10px;border-top:1px solid #edf0f5;color:#182033;white-space:nowrap}
.client-invoices a{color:#1858c8;font-weight:750;text-decoration:none}
.client-paid{background:#d9f7e5;color:#087b39;padding:6px 10px;border-radius:99px;font-size:11px;font-weight:800}
.client-unpaid{background:#fee2e2;color:#a21d1d;padding:6px 10px;border-radius:99px;font-size:11px;font-weight:800}
.client-quick{display:grid;grid-template-columns:1fr 1fr;gap:11px}
.client-quick a{border-radius:12px;padding:16px 9px;text-align:center;text-decoration:none;font-size:13px;font-weight:750;color:#31205f;background:#f2edff;border:1px solid #e7dcff;min-height:92px;display:flex;flex-direction:column;align-items:center;justify-content:center}
.client-quick a:nth-child(2){background:#edf5ff;border-color:#dceaff;color:#1556a8}
.client-quick a:nth-child(3){background:#eaf9f1;border-color:#d6f2e3;color:#087b39}
.client-quick a:nth-child(4){background:#fff4e9;border-color:#ffead5;color:#b84b08}
.client-quick b{display:block;font-size:25px;margin-bottom:5px}
.client-empty{padding:24px;text-align:center;color:#64748b;font-size:13px}
.client-dash .table-responsive{border:1px solid var(--cd-line);border-radius:10px}
.client-dash .status{border:0}
@media(max-width:1150px){.client-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.client-columns{grid-template-columns:minmax(0,1.4fr) minmax(270px,.9fr)}.client-service{flex-wrap:wrap}.client-service-due{margin-left:58px}}
@media(max-width:900px){.client-columns{grid-template-columns:1fr}}
@media(max-width:650px){.client-welcome{align-items:flex-start;flex-direction:column}.client-welcome h1{font-size:23px}.client-stats{gap:9px}.client-stat{padding:12px;gap:9px;min-height:105px}.client-stat-icon{width:43px;height:43px;flex-basis:43px;border-radius:13px;font-size:19px}.client-stat strong{font-size:20px}.client-stat span{font-size:11px}.client-stat a{font-size:11px;margin-top:5px}.client-service{gap:9px}.client-service-due{margin-left:54px;min-width:auto}.client-invoices{min-width:650px}.client-panel{padding:13px}}
@media(max-width:390px){.client-stats{grid-template-columns:1fr 1fr}.client-stat{align-items:flex-start;flex-direction:column}.client-stat-icon{width:38px;height:38px;flex-basis:38px}}
</style>
<div class="client-dash">
 <div class="client-welcome">
  <div><h1>Welcome back, {{ $user->name }} 👋</h1><p>Manage your services, domains, billing and support all in one place.</p></div>
  <a class="btn client-order" href="{{ route('products.index') }}">🛒 &nbsp; Place New Order &nbsp;⌄</a>
 </div>
 <section class="client-stats">
  <div class="client-stat"><div class="client-stat-icon">▤</div><div><strong>{{ $serviceCount }}</strong><span>Active Services</span><a href="{{ route('client.services.index') }}">View Services →</a></div></div>
  <div class="client-stat"><div class="client-stat-icon">◎</div><div><strong>{{ $domainCount }}</strong><span>Domains</span><a href="{{ route('client.domains.index') }}">Manage Domains →</a></div></div>
  <div class="client-stat"><div class="client-stat-icon">▧</div><div><strong>{{ $user->currency ?: 'BDT' }} {{ number_format((float)$dueInvoicesTotal,2) }}</strong><span>Due Invoices</span><a href="{{ route('client.invoices.index') }}">Pay Now →</a></div></div>
  <div class="client-stat"><div class="client-stat-icon">☏</div><div><strong>{{ $openTicketCount }}</strong><span>Open Ticket</span><a href="{{ route('client.tickets.index') }}">View Tickets →</a></div></div>
 </section>
 <div class="client-columns">
  <div>
   <section class="client-panel" id="client-services">
    <div class="client-panel-head"><div class="client-panel-title"><span class="client-panel-icon">▤</span><h2>Your Active Services</h2></div><a href="{{ route('client.services.index') }}">View All</a></div>
    @forelse($recentServices as $service)
     <article class="client-service">
      <div class="client-service-icon">▤</div>
      <div class="client-service-main"><strong>{{ $service->product?->name ?? 'Hosting service' }}</strong><small>{{ $service->domain ?: 'Domain not set' }}</small></div>
      <span class="client-pill">Active</span>
      <div class="client-service-due">Next Due: {{ $service->next_due_date?->format('d M Y') ?? '—' }}</div>
      @if($service->server && $service->username)
       <a class="client-manage" href="https://{{ preg_replace('/^https?:\\/\\//i','',$service->server->hostname) }}:2083" target="_blank" rel="noopener noreferrer">Manage &nbsp;⌄</a>
      @else
       <a class="client-manage" href="{{ route('client.services.index') }}">Manage &nbsp;⌄</a>
      @endif
     </article>
    @empty<div class="client-empty">No active services yet. Place an order to get started.</div>@endforelse
   </section>
   <section class="client-panel" id="client-invoices">
    <div class="client-panel-head"><div class="client-panel-title"><span class="client-panel-icon">▧</span><h2>Recent Invoices</h2></div><a href="{{ route('client.invoices.index') }}">View All</a></div>
    <div class="table-responsive"><table class="client-invoices"><thead><tr><th>Invoice #</th><th>Description</th><th>Amount</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse($recentInvoices->take(3) as $invoice)
     <tr><td><a href="{{ route('client.invoices.index') }}">{{ $invoice->invoice_number }}</a></td><td>ResellNom service invoice</td><td>{{ $invoice->currency }} {{ number_format((float)$invoice->total,2) }}</td><td><span class="{{ $invoice->status==='paid'?'client-paid':'client-unpaid' }}">{{ ucfirst(str_replace('_',' ',$invoice->status)) }}</span></td><td>@if(in_array($invoice->status,['unpaid','partially_paid','overdue'],true))<a class="btn btn-sm" href="{{ route('payments.create',$invoice) }}">Pay Now</a>@endif</td></tr>
    @empty<tr><td colspan="5" class="client-empty">No invoices found.</td></tr>@endforelse
    </tbody></table></div>
   </section>
  </div>
  <aside>
   <section class="client-panel">
    <div class="client-panel-head"><div class="client-panel-title"><span class="client-panel-icon">♙</span><h2>Account Overview</h2></div></div>
    <div class="client-account-row"><span>Client ID</span><strong>#RN{{ str_pad((string)$user->id,6,'0',STR_PAD_LEFT) }}</strong></div>
    <div class="client-account-row"><span>Email</span><strong>{{ $user->email }}</strong></div>
    <div class="client-account-row"><span>Phone</span><strong>{{ $user->phone ?: 'Not provided' }}</strong></div>
    <div class="client-account-row"><span>Account Status</span><strong><span class="client-pill">{{ ucfirst($user->status ?? 'Active') }}</span></strong></div>
    <div class="client-account-row"><span>Member Since</span><strong>{{ $user->created_at?->format('d M Y') ?? '—' }}</strong></div>
    <a class="client-outline" href="{{ route('dashboard') }}">✎ &nbsp; Account Details</a>
   </section>
   <section class="client-panel">
    <div class="client-panel-head"><div class="client-panel-title"><span class="client-panel-icon">ϟ</span><h2>Quick Actions</h2></div></div>
    <div class="client-quick">
     <a href="{{ route('products.index') }}"><b>▤</b>Order Hosting</a>
     <a href="{{ route('client.domains.index') }}"><b>◎</b>Register Domain</a>
     <a href="{{ route('client.tickets.create') }}"><b>☏</b>Open Ticket</a>
     <a href="{{ route('client.wallet') }}"><b>▣</b>Add Funds</a>
    </div>
   </section>
  </aside>
 </div>
</div>
@endif
@endsection