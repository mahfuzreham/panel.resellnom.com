@extends('layouts.app')
@section('title','Reports')
@section('content')
<div class="admin-page-heading"><div><h1>Reports</h1><p>Operational summary from recorded platform data.</p></div></div>
<form method="get" class="card stack" style="align-items:end;margin-bottom:18px"><div><label class="label">From</label><input class="field" type="date" name="from" value="{{ $from->format('Y-m-d') }}"></div><div><label class="label">To</label><input class="field" type="date" name="to" value="{{ $to->format('Y-m-d') }}"></div><button class="btn">Apply range</button></form>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr));margin-bottom:18px">
@foreach([['Orders',$metrics['orders']],['Invoices',$metrics['invoices']],['New Clients',$metrics['clients']],['Active Services',$metrics['active_services']],['Overdue Invoices',$metrics['overdue_invoices']]] as [$label,$value])<div class="card"><div class="muted">{{ $label }}</div><div style="font-size:28px;font-weight:850;margin-top:8px">{{ number_format($value) }}</div></div>@endforeach
</div>
<section class="card"><h2>Collected payments by currency</h2><p class="muted">Only transactions marked completed are included. Different currencies are intentionally kept separate.</p><div class="table-responsive"><table class="table"><thead><tr><th>Currency</th><th>Successful transactions</th><th>Collected</th></tr></thead><tbody>@forelse($revenue as $r)<tr><td>{{ $r->currency }}</td><td>{{ number_format($r->count) }}</td><td><strong>{{ $r->currency }} {{ number_format((float)$r->total,2) }}</strong></td></tr>@empty<tr><td colspan="3" class="muted">No completed payments in this date range.</td></tr>@endforelse</tbody></table></div></section>
@endsection