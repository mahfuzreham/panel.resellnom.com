@extends('layouts.app')
@section('title', 'Hosting Servers')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px">
    <div><h1>Hosting servers</h1><p class="muted">Connect cPanel/WHM servers using a restricted API token.</p></div>
</div>
@if($errors->any())
    <div class="card" style="border-color:#fecaca;color:#991b1b;margin-bottom:16px">
        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
@endif
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(320px,1fr));align-items:start">
    <section class="card">
        <h2>Add cPanel / WHM server</h2>
        <form method="post" action="{{ route('admin.servers.store') }}">@csrf
            <label class="label">Server name</label>
            <input class="field" name="name" required value="{{ old('name') }}" placeholder="ResellNom WHM Node 01">
            <label class="label">Hostname (DNS name preferred)</label>
            <input class="field" name="hostname" required value="{{ old('hostname') }}" placeholder="whm.example.com">
            <label class="label">WHM port</label>
            <input class="field" type="number" name="port" min="1" max="65535" value="{{ old('port', 2087) }}" required>
            <label class="label">Panel</label>
            <select class="field" name="panel_type"><option value="cpanel">cPanel / WHM</option></select>
            <label class="label">WHM API username</label>
            <input class="field" name="username" required value="{{ old('username', 'root') }}">
            <label class="label">WHM API token</label>
            <input class="field" type="password" name="api_token" required autocomplete="new-password">
            <p class="muted">Use HTTPS with a valid certificate and a dedicated WHM API token with minimum required privileges. The token is encrypted in the database and never displayed again.</p>
            <button class="btn" type="submit">Save server</button>
        </form>
    </section>
    <section class="card">
        <h2>Configured servers</h2>
        @forelse($servers as $server)
            <div style="padding:14px 0;border-bottom:1px solid #e5eaf1">
                <strong>{{ $server->name }}</strong>
                <div class="muted">{{ $server->hostname }}:{{ $server->port }} · {{ strtoupper($server->panel_type) }} · {{ ucfirst($server->status) }}</div>
                <small class="muted">Last check: {{ $server->last_checked_at?->diffForHumans() ?? 'Not tested' }}</small>
                @if($server->last_check_message)<div class="muted">{{ $server->last_check_message }}</div>@endif
                <div style="display:flex;gap:8px;margin-top:10px">
                    <form method="post" action="{{ route('admin.servers.test', $server) }}">@csrf<button class="btn btn-light" type="submit">Test connection</button></form>
                    <form method="post" action="{{ route('admin.servers.toggle', $server) }}">@csrf<button class="btn btn-light" type="submit">{{ $server->status === 'active' ? 'Disable' : 'Enable' }}</button></form>
                </div>
            </div>
        @empty
            <p class="muted">No servers configured yet.</p>
        @endforelse
        {{ $servers->links() }}
    </section>
</div>
@endsection
