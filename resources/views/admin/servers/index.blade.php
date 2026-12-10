@extends('layouts.app')
@section('title', 'Hosting Servers')
@section('content')
<div class="admin-page-heading"><div><h1>Hosting Servers</h1><p>Configure WHM API access, server IP and authoritative nameservers.</p></div></div>
@if($errors->any())<div class="card" style="border-color:#b94a48;color:#f1b7b5;margin-bottom:16px">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(320px,1fr));align-items:start">
<section class="card">
<h2>Add cPanel / WHM Server</h2>
<form method="post" action="{{ route('admin.servers.store') }}">@csrf
<label class="label">Server name</label><input class="field" name="name" required value="{{ old('name') }}" placeholder="ResellNom WHM Node 01">
<label class="label">Hostname (must match SSL certificate)</label><input class="field" name="hostname" required value="{{ old('hostname') }}" placeholder="whm.example.com">
<label class="label">Server main IP address</label><input class="field" name="ip_address" value="{{ old('ip_address') }}" placeholder="203.0.113.10">
<div class="grid" style="grid-template-columns:1fr 1fr;gap:10px"><div><label class="label">Nameserver 1</label><input class="field" name="nameserver1" value="{{ old('nameserver1') }}" placeholder="ns1.example.com"></div><div><label class="label">Nameserver 2</label><input class="field" name="nameserver2" value="{{ old('nameserver2') }}" placeholder="ns2.example.com"></div></div>
<label class="label">WHM port</label><input class="field" type="number" name="port" min="1" max="65535" value="{{ old('port',2087) }}" required>
<label class="label">Panel</label><select class="field" name="panel_type"><option value="cpanel">cPanel / WHM</option></select>
<label class="label">WHM API username</label><input class="field" name="username" required value="{{ old('username','root') }}">
<label class="label">WHM API token</label><input class="field" type="password" name="api_token" required autocomplete="new-password">
<p class="muted" style="font-size:12px">Saving automatically tests the WHM API version endpoint. The token is encrypted at rest. Use a WHM API token, not a cPanel account token.</p>
<button class="btn" type="submit">Save & Test Connection</button>
</form>
</section>
<section class="card">
<h2>Configured Servers</h2>
@forelse($servers as $server)
<div style="padding:14px 0;border-bottom:1px solid var(--border)">
<strong>{{ $server->name }}</strong>
<div class="muted">{{ $server->hostname }}:{{ $server->port }} · {{ strtoupper($server->panel_type) }} · {{ ucfirst($server->status) }}</div>
<div class="muted">Main IP: {{ $server->ip_address ?: 'Not set' }}</div>
<div class="muted">Nameservers: {{ $server->nameserver1 ?: '—' }} · {{ $server->nameserver2 ?: '—' }}</div>
<small class="muted">Last check: {{ $server->last_checked_at?->diffForHumans() ?? 'Not tested' }}</small>
@if($server->last_check_message)<div class="muted" style="margin-top:5px;overflow-wrap:anywhere">{{ $server->last_check_message }}</div>@endif
<div class="stack" style="gap:8px;margin-top:10px">
<form method="post" action="{{ route('admin.servers.test',$server) }}">@csrf<button class="btn btn-light" type="submit">Test Connection</button></form>
<form method="post" action="{{ route('admin.servers.toggle',$server) }}">@csrf<button class="btn btn-light" type="submit">{{ $server->status==='active'?'Disable':'Enable' }}</button></form>
</div>
</div>
@empty<p class="muted">No servers configured yet.</p>@endforelse
{{ $servers->links() }}
</section>
</div>
@endsection
