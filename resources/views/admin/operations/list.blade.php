@extends('layouts.app')
@section('title',$title)
@section('content')
<div class="admin-page-heading"><div><h1>{{ $title }}</h1><p>{{ $description }}</p></div><span class="status">{{ $records->total() }} records</span></div>
<form method="get" class="card stack" style="margin-bottom:16px;align-items:end"><div style="flex:1;min-width:200px"><label class="label">Search</label><input class="field" name="q" value="{{ request('q') }}" placeholder="Client name, email or record ID"></div><div style="min-width:170px"><label class="label">Status</label><select class="field" name="status"><option value="">All statuses</option>@foreach($statuses as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select></div><button class="btn">Filter</button><a class="btn btn-light" href="{{ url()->current() }}">Reset</a></form>
<div class="card"><div class="table-responsive"><table class="table"><thead><tr><th>Reference</th><th>Client</th><th>Details</th><th>Status</th><th>Amount</th><th>{{ $kind==='services'?'Next due':'Date' }}</th></tr></thead><tbody>
@forelse($rows as $row)<tr><td><strong>{{ $row['reference'] }}</strong></td><td>{{ $row['client'] }}</td><td>{{ $row['description'] }}</td><td><span class="status status-{{ $row['status'] }}">{{ ucfirst(str_replace('_',' ',$row['status'])) }}</span></td><td>{{ $row['amount'] }}</td><td>{{ $row['date'] }}</td></tr>@empty<tr><td colspan="6" class="text-center muted">No records found.</td></tr>@endforelse
</tbody></table></div>{{ $records->links() }}</div>
@endsection