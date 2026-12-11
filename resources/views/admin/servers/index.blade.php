@extends('layouts.app')
@section('title', 'Servers')
@section('content')
<style>
.whmcs-servers{max-width:1500px;margin:0 auto;color:var(--text)}.whmcs-head{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px}.whmcs-head h1{font-size:26px;margin:0 0 5px;font-weight:650}.whmcs-head p{margin:0;color:var(--muted);font-size:13px}.whmcs-head-actions{display:flex;gap:9px;align-items:center;flex-wrap:wrap}.whmcs-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;border:1px solid var(--border);border-radius:4px;padding:9px 13px;background:var(--card);color:var(--text);font-size:13px;font-weight:600;text-decoration:none;cursor:pointer;white-space:nowrap}.whmcs-btn.primary{background:var(--primary);border-color:var(--primary);color:#fff}.whmcs-btn.danger{color:#c94b4b}.whmcs-btn:hover{filter:brightness(.96)}.whmcs-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:18px}.whmcs-stat{background:var(--card);border:1px solid var(--border);border-radius:5px;padding:15px 17px}.whmcs-stat small{display:block;color:var(--muted);font-size:11px;text-transform:uppercase;letter-spacing:.05em;margin-bottom:7px}.whmcs-stat strong{font-size:23px;font-weight:650}.whmcs-card{background:var(--card);border:1px solid var(--border);border-radius:5px;margin-bottom:18px;overflow:hidden}.whmcs-card-head{padding:14px 17px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;gap:12px}.whmcs-card-head h2{font-size:15px;font-weight:650;margin:0}.whmcs-card-body{padding:17px}.whmcs-table-wrap{overflow-x:auto}.whmcs-table{width:100%;border-collapse:collapse;font-size:13px;min-width:850px}.whmcs-table th{text-align:left;background:rgba(127,127,127,.055);color:var(--muted);font-size:11px;text-transform:uppercase;letter-spacing:.04em;font-weight:700;padding:12px 14px;border-bottom:1px solid var(--border)}.whmcs-table td{padding:13px 14px;border-bottom:1px solid var(--border);vertical-align:middle}.whmcs-table tr:last-child td{border-bottom:0}.whmcs-table code{font-size:12px}.whmcs-server-name{font-weight:700;margin-bottom:4px}.whmcs-muted{color:var(--muted);font-size:12px;overflow-wrap:anywhere}.whmcs-status{display:inline-block;border-radius:3px;padding:4px 8px;font-size:11px;font-weight:700;background:rgba(34,160,107,.12);color:#209665}.whmcs-status.off{background:rgba(148,163,184,.16);color:var(--muted)}.whmcs-status.warn{background:rgba(220,102,102,.12);color:#c94b4b}.whmcs-actions{display:flex;gap:6px;flex-wrap:wrap}.whmcs-actions form{margin:0}.whmcs-actions .whmcs-btn{padding:6px 9px;font-size:11px}.whmcs-empty{text-align:center;padding:35px 15px;color:var(--muted)}.whmcs-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 14px}.whmcs-field{margin-bottom:14px;min-width:0}.whmcs-field.full{grid-column:1/-1}.whmcs-field label{display:block;font-size:12px;font-weight:650;margin-bottom:6px}.whmcs-field .field{width:100%;box-sizing:border-box}.whmcs-help{font-size:11px;color:var(--muted);line-height:1.55;margin:5px 0 0}.whmcs-details{border-top:1px solid var(--border)}.whmcs-details summary{padding:14px 17px;cursor:pointer;font-size:13px;font-weight:650;list-style:none;display:flex;justify-content:space-between}.whmcs-details summary::-webkit-details-marker{display:none}.whmcs-details summary:after{content:'＋';color:var(--muted)}.whmcs-details[open] summary:after{content:'−'}.whmcs-alert{padding:12px 15px;border:1px solid var(--border);border-radius:4px;margin-bottom:14px;font-size:13px}.whmcs-permissions{margin-top:0}.whmcs-permissions .whmcs-table{min-width:680px}@media(max-width:900px){.whmcs-stats{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:600px){.whmcs-head{align-items:flex-start;flex-direction:column}.whmcs-head-actions{width:100%}.whmcs-stats{gap:8px}.whmcs-stat{padding:12px}.whmcs-stat strong{font-size:19px}.whmcs-form-grid{grid-template-columns:1fr}.whmcs-field.full{grid-column:auto}.whmcs-card-body{padding:13px}}
</style>
<div class="whmcs-servers">
 <header class="whmcs-head">
  <div><h1>Servers</h1><p>Configure and manage your hosting infrastructure and WHM connections.</p></div>
  <div class="whmcs-head-actions"><a class="whmcs-btn" href="{{ route('admin.server-groups.index') }}">Server Groups</a><a class="whmcs-btn primary" href="#add-server" onclick="document.getElementById('add-server-details').open=true">＋ Add New Server</a></div>
 </header>
 @if(session('status'))<div class="whmcs-alert" style="border-color:#22a06b;color:#22a06b">{{ session('status') }}</div>@endif
 @if($errors->any())<div class="whmcs-alert" style="border-color:#dc6666;color:#dc6666">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
 <div class="whmcs-stats">
  <div class="whmcs-stat"><small>Total Servers</small><strong>{{ $servers->total() }}</strong></div>
  <div class="whmcs-stat"><small>Active on this page</small><strong>{{ $servers->getCollection()->where('status','active')->count() }}</strong></div>
  <div class="whmcs-stat"><small>Disabled on this page</small><strong>{{ $servers->getCollection()->where('status','!=','active')->count() }}</strong></div>
  <div class="whmcs-stat"><small>Server Groups</small><strong>{{ $serverGroups->count() }}</strong></div>
 </div>
 <section class="whmcs-card">
  <div class="whmcs-card-head"><h2>Configured Servers</h2><span class="whmcs-muted">{{ $servers->total() }} server(s)</span></div>
  <div class="whmcs-table-wrap">
   <table class="whmcs-table">
    <thead><tr><th>Server Name</th><th>IP Address</th><th>Groups</th><th>Accounts / Capacity</th><th>Status</th><th>Last Check</th><th>Actions</th></tr></thead>
    <tbody>
    @forelse($servers as $server)
     <tr>
      <td><div class="whmcs-server-name">{{ $server->name }}</div><div class="whmcs-muted">{{ $server->hostname }}:{{ $server->port }} · {{ strtoupper($server->panel_type) }}</div></td>
      <td><div>{{ $server->ip_address ?: '—' }}</div><div class="whmcs-muted">{{ $server->datacenter ?: 'Datacenter not set' }}</div></td>
      <td>{{ $server->groups->pluck('name')->join(', ') ?: 'Ungrouped' }}</td>
      <td>{{ $server->max_accounts ?: 'Unlimited / unset' }}<div class="whmcs-muted">Monthly cost: {{ number_format((float)$server->monthly_cost,2) }}</div></td>
      <td><span class="whmcs-status {{ $server->status !== 'active' ? 'off' : '' }}">{{ ucfirst($server->status) }}</span></td>
      <td><div>{{ $server->last_checked_at?->diffForHumans() ?? 'Never' }}</div><div class="whmcs-muted" title="{{ $server->last_check_message }}">{{ \Illuminate\Support\Str::limit($server->last_check_message ?: 'Not tested',55) }}</div></td>
      <td><div class="whmcs-actions">
       <a class="whmcs-btn" href="{{ route('admin.servers.edit',$server) }}">Edit</a>
       <form method="post" action="{{ route('admin.servers.test',$server) }}">@csrf<button class="whmcs-btn" type="submit">Test</button></form>
       <form method="post" action="{{ route('admin.servers.toggle',$server) }}">@csrf<button class="whmcs-btn" type="submit">{{ $server->status==='active'?'Disable':'Enable' }}</button></form>
       <form method="post" action="{{ route('admin.servers.destroy',$server) }}" onsubmit="return confirm('Permanently delete this server? This cannot be undone.');">@csrf @method('DELETE')<button class="whmcs-btn danger" type="submit">Delete</button></form>
      </div></td>
     </tr>
    @empty<tr><td colspan="7"><div class="whmcs-empty">No servers configured yet. Use “Add New Server” to connect your first WHM node.</div></td></tr>@endforelse
    </tbody>
   </table>
  </div>
  <div class="whmcs-card-body">{{ $servers->links() }}</div>
 </section>
 <section class="whmcs-card" id="add-server">
  <details class="whmcs-details" id="add-server-details">
   <summary>Add a New cPanel / WHM Server</summary>
   <div class="whmcs-card-body">
    <form method="post" action="{{ route('admin.servers.store') }}">@csrf
     <div class="whmcs-form-grid">
      <div class="whmcs-field"><label>Server Name</label><input class="field" name="name" required value="{{ old('name') }}" placeholder="ResellNom WHM Node 01"></div>
      <div class="whmcs-field"><label>Hostname</label><input class="field" name="hostname" required value="{{ old('hostname') }}" placeholder="whm.example.com"><p class="whmcs-help">Use the hostname covered by the WHM SSL certificate. Do not enter a URL path.</p></div>
      <div class="whmcs-field"><label>Main Server IP Address</label><input class="field" name="ip_address" value="{{ old('ip_address') }}" placeholder="203.0.113.10"></div>
      <div class="whmcs-field"><label>Assigned IP Addresses</label><textarea class="field" name="assigned_ips" rows="2" placeholder="One IP address per line">{{ old('assigned_ips') }}</textarea></div>
      <div class="whmcs-field"><label>Monthly Server Cost</label><input class="field" type="number" min="0" step="0.01" name="monthly_cost" value="{{ old('monthly_cost',0) }}"></div>
      <div class="whmcs-field"><label>Datacenter / NOC</label><input class="field" name="datacenter" value="{{ old('datacenter') }}" placeholder="Provider / location"></div>
      <div class="whmcs-field"><label>Maximum cPanel Accounts</label><input class="field" type="number" min="0" name="max_accounts" value="{{ old('max_accounts') }}" placeholder="Leave blank if unlimited"></div>
      <div class="whmcs-field"><label>Server Groups</label><select class="field" name="group_ids[]" multiple size="3">@foreach($serverGroups as $group)<option value="{{ $group->id }}" @selected(in_array($group->id, old('group_ids', [])))>{{ $group->name }}</option>@endforeach</select><p class="whmcs-help">Use Ctrl (Windows) or Command (Mac) to select multiple groups. <a href="{{ route('admin.server-groups.index') }}">Manage groups</a>.</p></div>
      <div class="whmcs-field"><label>Nameserver 1</label><input class="field" name="nameserver1" value="{{ old('nameserver1') }}" placeholder="ns1.example.com"></div>
      <div class="whmcs-field"><label>Nameserver 2</label><input class="field" name="nameserver2" value="{{ old('nameserver2') }}" placeholder="ns2.example.com"></div>
      <div class="whmcs-field"><label>WHM Port</label><input class="field" type="number" name="port" min="1" max="65535" value="{{ old('port',2087) }}" required></div>
      <div class="whmcs-field"><label>Panel Type</label><select class="field" name="panel_type"><option value="cpanel">cPanel / WHM</option></select></div>
      <div class="whmcs-field"><label>WHM API Username</label><input class="field" name="username" required value="{{ old('username','root') }}"></div>
      <div class="whmcs-field"><label>WHM API Token</label><input class="field" type="password" name="api_token" required autocomplete="new-password" placeholder="Paste WHM API token"></div>
     </div>
     <p class="whmcs-help" style="margin:0 0 14px">Saving automatically tests the WHM API. API tokens are encrypted at rest. Use a WHM API token, not a cPanel account token.</p>
     <button class="whmcs-btn primary" type="submit">Save Server &amp; Test Connection</button>
    </form>
   </div>
  </details>
 </section>
 <section class="whmcs-card whmcs-permissions">
  <div class="whmcs-card-head"><h2>WHM API Permission Diagnostics</h2><span class="whmcs-muted">Least-privilege access</span></div>
  <div class="whmcs-card-body">
   <p class="whmcs-help" style="margin:0 0 12px">ResellNom checks the WHM API functions listed below. The connection test uses <code>listaccts</code>; it does not request or check the server version.</p>
   <div class="whmcs-table-wrap"><table class="whmcs-table">
    <thead><tr><th>API Function</th><th>WHM ACL / Permission</th><th>Purpose</th><th>Status</th></tr></thead>
    <tbody>
    @foreach($whmApiPermissions as $permission)
     @php $tested=false; $missing=false; foreach($servers as $configuredServer){$message=strtolower((string)$configuredServer->last_check_message);if(str_contains($message,strtolower($permission['function']))){$tested=true;if(str_contains($message,'permission')||str_contains($message,'privilege')||str_contains($message,'not authorized')||str_contains($message,'access denied'))$missing=true;}} @endphp
     <tr><td><code>{{ $permission['function'] }}</code></td><td><strong>{{ $permission['acl'] }}</strong><div class="whmcs-muted">{{ $permission['label'] }}</div></td><td>{{ $permission['purpose'] }}</td><td>@if($missing)<span class="whmcs-status warn">Missing</span>@elseif($tested)<span class="whmcs-status">Passed</span>@else<span class="whmcs-status off">Not tested</span>@endif</td></tr>
    @endforeach
    </tbody>
   </table></div>
   <p class="whmcs-help" style="margin-top:12px">Grant only the ACL permissions required by your enabled functions. ResellNom does not require <code>basic-system-info</code> or the broad <code>Everything</code> privilege.</p>
  </div>
 </section>
</div>
@endsection
