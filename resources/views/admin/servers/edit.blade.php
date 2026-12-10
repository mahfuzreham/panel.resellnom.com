@extends('layouts.app')
@section('title', 'Edit Hosting Server')
@section('content')
<style>
.server-edit{max-width:900px;margin:0 auto}.server-edit-head{margin-bottom:20px}.server-edit-head h1{margin:0 0 6px;font-size:26px}.server-edit-head p{margin:0;color:var(--muted)}.server-edit-card{border:1px solid var(--border);border-radius:16px;background:var(--card);padding:24px}.server-edit-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.server-edit-field{min-width:0}.server-edit-field.full{grid-column:1/-1}.server-edit-field label{display:block;font-size:13px;font-weight:700;margin-bottom:7px}.server-edit-field .field{width:100%;box-sizing:border-box}.server-edit-note{font-size:12px;color:var(--muted);line-height:1.6;margin:7px 0 0}.server-edit-actions{display:flex;gap:9px;flex-wrap:wrap;margin-top:20px}@media(max-width:600px){.server-edit-card{padding:16px}.server-edit-grid{grid-template-columns:1fr}.server-edit-field.full{grid-column:auto}}
</style>
<div class="server-edit">
 <div class="server-edit-head"><div class="server-kicker">Infrastructure · Server settings</div><h1>Edit {{ $server->name }}</h1><p>Update the saved connection details. Leave the API token blank to keep the current token.</p></div>
 @if($errors->any())<div class="card" style="margin-bottom:16px;border-color:#dc6666;color:#dc6666">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
 <section class="server-edit-card">
  <form method="post" action="{{ route('admin.servers.update',$server) }}">@csrf @method('PUT')
   <div class="server-edit-grid">
    <div class="server-edit-field"><label>Server name</label><input class="field" name="name" required value="{{ old('name',$server->name) }}"></div>
    <div class="server-edit-field"><label>Hostname</label><input class="field" name="hostname" required value="{{ old('hostname',$server->hostname) }}" placeholder="whm.example.com"></div>
    <div class="server-edit-field"><label>Main server IP</label><input class="field" name="ip_address" value="{{ old('ip_address',$server->ip_address) }}" placeholder="203.0.113.10"></div>
    <div class="server-edit-field"><label>WHM port</label><input class="field" type="number" name="port" min="1" max="65535" required value="{{ old('port',$server->port) }}"></div>
    <div class="server-edit-field"><label>Nameserver 1</label><input class="field" name="nameserver1" value="{{ old('nameserver1',$server->nameserver1) }}" placeholder="ns1.example.com"></div>
    <div class="server-edit-field"><label>Nameserver 2</label><input class="field" name="nameserver2" value="{{ old('nameserver2',$server->nameserver2) }}" placeholder="ns2.example.com"></div>
    <div class="server-edit-field"><label>Panel type</label><select class="field" name="panel_type"><option value="cpanel" selected>cPanel / WHM</option></select></div>
    <div class="server-edit-field"><label>WHM API username</label><input class="field" name="username" required value="{{ old('username',$server->username) }}"></div>
    <div class="server-edit-field full"><label>Replace WHM API token (optional)</label><input class="field" type="password" name="api_token" autocomplete="new-password" placeholder="Leave blank to keep existing encrypted token"><p class="server-edit-note">For security, the current token is never displayed. A new token replaces it only when you enter one here.</p></div>
   </div>
   <div class="server-edit-actions"><button class="btn" type="submit">Save changes &amp; test connection</button><a class="btn btn-light" href="{{ route('admin.servers.index') }}">Cancel</a></div>
  </form>
 </section>
</div>
@endsection
