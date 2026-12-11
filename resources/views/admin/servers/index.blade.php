@extends('layouts.app')
@section('title', 'Hosting Servers')
@section('content')
<style>
.server-page{--server-muted:var(--muted);max-width:1440px;margin:0 auto}.server-hero{display:flex;justify-content:space-between;align-items:flex-end;gap:18px;margin-bottom:22px}.server-hero h1{font-size:28px;margin:0 0 6px}.server-hero p{margin:0;color:var(--muted)}.server-layout{display:grid;grid-template-columns:minmax(300px,.88fr) minmax(420px,1.12fr);gap:20px;align-items:start}.server-panel{border:1px solid var(--border);border-radius:16px;padding:22px;background:var(--card);box-shadow:0 8px 28px rgba(0,0,0,.08)}.server-panel h2{font-size:19px;margin:0 0 18px}.server-kicker{font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);margin-bottom:7px}.server-field{margin-bottom:14px}.server-field .label{display:block;margin-bottom:7px;font-size:13px;font-weight:700}.server-field .field{width:100%;box-sizing:border-box}.server-two{display:grid;grid-template-columns:1fr 1fr;gap:12px}.server-help{font-size:12px;color:var(--muted);line-height:1.6;margin:4px 0 16px}.server-list{display:grid;gap:12px}.server-item{border:1px solid var(--border);border-radius:13px;padding:17px;background:rgba(127,127,127,.035)}.server-item-top{display:flex;justify-content:space-between;gap:12px;align-items:flex-start}.server-name{font-size:16px;font-weight:800;margin-bottom:5px}.server-host{color:var(--muted);font-size:13px;overflow-wrap:anywhere}.server-badge{font-size:11px;font-weight:800;padding:5px 9px;border-radius:30px;background:rgba(34,197,94,.12);color:#22a06b;white-space:nowrap}.server-badge.off{background:rgba(148,163,184,.16);color:var(--muted)}.server-meta{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:15px 0}.server-meta div{padding:9px 10px;border-radius:9px;background:rgba(127,127,127,.07);min-width:0}.server-meta small{display:block;color:var(--muted);font-size:10px;text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px}.server-meta strong{display:block;font-size:12px;overflow-wrap:anywhere}.server-check{font-size:12px;color:var(--muted);line-height:1.5;overflow-wrap:anywhere}.server-actions{display:flex;flex-wrap:wrap;gap:8px;margin-top:13px}.server-actions form{margin:0}.server-actions .btn,.server-actions a{font-size:12px;padding:9px 12px;text-decoration:none}.server-empty{text-align:center;padding:30px 12px;color:var(--muted)}@media(max-width:900px){.server-layout{grid-template-columns:1fr}}@media(max-width:520px){.server-panel{padding:16px}.server-two,.server-meta{grid-template-columns:1fr}.server-hero{align-items:flex-start;flex-direction:column}}
</style>
<div class="server-page">
 <div class="server-hero"><div><div class="server-kicker">Setup · Products / Services · Servers</div><h1>Servers</h1><p>Manage server connections, groups and hosting capacity.</p></div><div class="stack"><a class="btn btn-light" href="{{ route('admin.server-groups.index') }}">Server Groups</a><span class="server-kicker">{{ $servers->total() }} configured</span></div></div>
 @if(session('status'))<div class="card" style="margin-bottom:16px;border-color:#22a06b;color:#22a06b">{{ session('status') }}</div>@endif
 @if($errors->any())<div class="card" style="margin-bottom:16px;border-color:#dc6666;color:#dc6666">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
 <section class="server-panel" style="margin-bottom:20px">
  <div class="server-kicker">WHM API · Permission diagnostics</div>
  <h2>Required API permissions</h2>
  <p class="server-help">These are the WHM API 1 functions currently used by ResellNom's cPanel/WHM integration. Status is based on the last connection test; functions that have not been safely tested are shown as Not tested.</p>
  <div style="overflow-x:auto">
   <table style="width:100%;border-collapse:collapse;font-size:13px">
    <thead><tr style="text-align:left;border-bottom:1px solid var(--border)"><th style="padding:10px">API function</th><th style="padding:10px">WHM ACL / Permission</th><th style="padding:10px">Used for</th><th style="padding:10px">Status</th></tr></thead>
    <tbody>
    @foreach($whmApiPermissions as $permission)
     @php
      $tested = false; $missing = false;
      foreach($servers as $configuredServer) {
       $message = strtolower((string) $configuredServer->last_check_message);
       if (str_contains($message, strtolower($permission['function']))) {
        $tested = true;
        if (str_contains($message, 'permission') || str_contains($message, 'privilege') || str_contains($message, 'not authorized') || str_contains($message, 'access denied')) $missing = true;
       }
      }
     @endphp
     <tr style="border-bottom:1px solid var(--border)">
      <td style="padding:10px"><code>{{ $permission['function'] }}</code></td>
      <td style="padding:10px"><strong>{{ $permission['acl'] }}</strong><br><span class="server-help">{{ $permission['label'] }}</span></td>
      <td style="padding:10px">{{ $permission['purpose'] }}</td>
      <td style="padding:10px">
       @if($missing)<span class="server-badge" style="background:rgba(220,70,70,.13);color:#dc6666">Missing</span>
       @elseif($tested)<span class="server-badge">Passed</span>
       @else<span class="server-badge off">Not tested</span>@endif
      </td>
     </tr>
    @endforeach
    </tbody>
   </table>
  </div>
  <p class="server-help" style="margin-top:12px">For this current WHM error, enable <strong>Basic System Information</strong> (ACL: <code>basic-system-info</code>) for the token's WHM user. ResellNom does not request the broad <code>Everything</code> privilege.</p>
 </section>
 <div class="server-layout">
  <section class="server-panel">
   <div class="server-kicker">New connection</div><h2>Add a cPanel / WHM server</h2>
   <form method="post" action="{{ route('admin.servers.store') }}">@csrf
    <div class="server-field"><label class="label">Server name</label><input class="field" name="name" required value="{{ old('name') }}" placeholder="ResellNom WHM Node 01"></div>
    <div class="server-field"><label class="label">Hostname</label><input class="field" name="hostname" required value="{{ old('hostname') }}" placeholder="whm.example.com"><p class="server-help">Use the hostname covered by the WHM SSL certificate. Do not enter a URL path.</p></div>
    <div class="server-field"><label class="label">Main server IP address</label><input class="field" name="ip_address" value="{{ old('ip_address') }}" placeholder="203.0.113.10"></div>
    <div class="server-field"><label class="label">Assigned IP addresses</label><textarea class="field" name="assigned_ips" rows="2" placeholder="One IP address per line">{{ old('assigned_ips') }}</textarea></div>
    <div class="server-two"><div class="server-field"><label class="label">Monthly server cost</label><input class="field" type="number" min="0" step="0.01" name="monthly_cost" value="{{ old('monthly_cost',0) }}" placeholder="0.00"></div><div class="server-field"><label class="label">Datacenter / NOC</label><input class="field" name="datacenter" value="{{ old('datacenter') }}" placeholder="Provider / location"></div></div>
    <div class="server-field"><label class="label">Maximum cPanel accounts</label><input class="field" type="number" min="0" name="max_accounts" value="{{ old('max_accounts') }}" placeholder="Unlimited / not set"></div>
    <div class="server-field"><label class="label">Server Groups</label><select class="field" name="group_ids[]" multiple size="3">@foreach($serverGroups as $group)<option value="{{ $group->id }}" @selected(in_array($group->id, old('group_ids', [])))>{{ $group->name }}</option>@endforeach</select><p class="server-help">Hold Ctrl (Windows) or Command (Mac) to select multiple groups. <a href="{{ route('admin.server-groups.index') }}">Manage groups</a>.</p></div>
    <div class="server-two"><div class="server-field"><label class="label">Nameserver 1</label><input class="field" name="nameserver1" value="{{ old('nameserver1') }}" placeholder="ns1.example.com"></div><div class="server-field"><label class="label">Nameserver 2</label><input class="field" name="nameserver2" value="{{ old('nameserver2') }}" placeholder="ns2.example.com"></div></div>
    <div class="server-two"><div class="server-field"><label class="label">WHM port</label><input class="field" type="number" name="port" min="1" max="65535" value="{{ old('port',2087) }}" required></div><div class="server-field"><label class="label">Panel type</label><select class="field" name="panel_type"><option value="cpanel">cPanel / WHM</option></select></div></div>
    <div class="server-field"><label class="label">WHM API username</label><input class="field" name="username" required value="{{ old('username','root') }}"></div>
    <div class="server-field"><label class="label">WHM API token</label><input class="field" type="password" name="api_token" required autocomplete="new-password" placeholder="Paste WHM API token"></div>
    <p class="server-help">Saving automatically tests the WHM API. API tokens are encrypted at rest. Use a WHM API token, not a cPanel account token.</p>
    <button class="btn" type="submit">Save server &amp; test</button>
   </form>
  </section>
  <section class="server-panel">
   <div class="server-kicker">Your infrastructure</div><h2>Configured servers</h2>
   <div class="server-list">
   @forelse($servers as $server)
    <article class="server-item">
     <div class="server-item-top"><div><div class="server-name">{{ $server->name }}</div><div class="server-host">{{ $server->hostname }}:{{ $server->port }} · {{ strtoupper($server->panel_type) }}</div></div><span class="server-badge {{ $server->status !== 'active' ? 'off' : '' }}">{{ ucfirst($server->status) }}</span></div>
     <div class="server-meta"><div><small>Groups</small><strong>{{ $server->groups->pluck('name')->join(', ') ?: 'Ungrouped' }}</strong></div><div><small>Main IP</small><strong>{{ $server->ip_address ?: 'Not configured' }}</strong></div><div><small>Monthly cost</small><strong>{{ number_format((float) $server->monthly_cost,2) }}</strong></div><div><small>Datacenter / NOC</small><strong>{{ $server->datacenter ?: '—' }}</strong></div><div><small>Max accounts</small><strong>{{ $server->max_accounts ?: 'Not set' }}</strong></div><div><small>Nameservers</small><strong>{{ $server->nameserver1 ?: '—' }} · {{ $server->nameserver2 ?: '—' }}</strong></div></div>
     <div class="server-check">Last checked: {{ $server->last_checked_at?->diffForHumans() ?? 'Never' }}<br>{{ $server->last_check_message ?: 'No connection test has been run.' }}</div>
     <div class="server-actions">
      <a class="btn btn-light" href="{{ route('admin.servers.edit',$server) }}">Edit server</a>
      <form method="post" action="{{ route('admin.servers.test',$server) }}">@csrf<button class="btn btn-light" type="submit">Test connection</button></form>
      <form method="post" action="{{ route('admin.servers.toggle',$server) }}">@csrf<button class="btn btn-light" type="submit">{{ $server->status==='active'?'Disable':'Enable' }}</button></form>
      <form method="post" action="{{ route('admin.servers.destroy',$server) }}" onsubmit="return confirm('Permanently delete this server? This cannot be undone.');">@csrf @method('DELETE')<button class="btn btn-outline-danger" type="submit">Delete</button></form>
     </div>
    </article>
   @empty<div class="server-empty">No servers yet. Add your first WHM server using the form.</div>@endforelse
   </div>
   <div style="margin-top:16px">{{ $servers->links() }}</div>
  </section>
 </div>
</div>
@endsection
