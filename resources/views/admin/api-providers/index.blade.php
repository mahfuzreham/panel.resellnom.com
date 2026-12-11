@extends('layouts.app')
@section('title','Reseller API Providers')
@section('content')
<div class="admin-page-heading">
 <div><div class="muted" style="font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase">Configuration · Integrations</div><h1>Reseller API Providers</h1><p>Manage domain and hosting reseller API credentials, connection tests and provider status.</p></div>
</div>
@if($errors->has('provider'))<div class="alert alert-danger">{{ $errors->first('provider') }}</div>@endif
<div class="row" style="align-items:start">
 <section class="card">
  <h2>Add API Provider</h2>
  <form method="post" action="{{ route('admin.api-providers.store') }}">@csrf
   <label class="label">Provider name</label><input class="field" name="name" required placeholder="Example Registrar / Hosting API">
   <label class="label">Unique code</label><input class="field" name="code" required placeholder="provider_name">
   <label class="label">Service type</label><select class="field" name="service_type"><option value="both">Domain + Hosting</option><option value="domain">Domain only</option><option value="hosting">Hosting only</option></select>
   <label class="label">API Base URL (HTTPS)</label><input class="field" type="url" name="base_url" required placeholder="https://api.provider.com">
   <label class="label">Test endpoint path</label><input class="field" name="test_path" placeholder="/v1/account or /health">
   <label class="label">Authentication</label><select class="field" name="auth_type" data-auth-select><option value="bearer">Bearer Token</option><option value="api_key_header">API Key Header</option><option value="basic">HTTP Basic</option><option value="custom_header">Custom Header</option><option value="none">No Authentication</option></select>
   <div data-auth-fields="bearer"><label class="label">API Secret / Token</label><input class="field" type="password" name="api_secret" autocomplete="new-password"></div>
   <div data-auth-fields="api_key_header"><label class="label">Header name</label><input class="field" name="auth_header" placeholder="X-API-Key"><label class="label">API Key</label><input class="field" type="password" name="api_key" autocomplete="new-password"></div>
   <div data-auth-fields="basic"><label class="label">Username</label><input class="field" name="username"><label class="label">Password</label><input class="field" type="password" name="password"></div>
   <div data-auth-fields="custom_header"><label class="label">Header name</label><input class="field" name="auth_header" placeholder="Authorization"><label class="label">Header value</label><input class="field" type="password" name="custom_header_value"></div>
   <label class="label">Environment</label><select class="field" name="environment"><option value="sandbox">Sandbox</option><option value="production">Production</option></select>
   <p class="muted small">Credentials are encrypted in the database. New providers start disabled and must pass a connection test before activation.</p>
   <button class="btn" type="submit">Save API Provider</button>
  </form>
 </section>
 <section class="card">
  <h2>Configured Providers ({{ $providers->total() }})</h2>
  @forelse($providers as $provider)
   <article style="padding:15px 0;border-bottom:1px solid var(--border)">
    <div class="stack" style="justify-content:space-between"><strong>{{ $provider->name }}</strong><span class="status {{ $provider->is_enabled?'status-active':'status-pending' }}">{{ $provider->is_enabled?'Enabled':'Disabled' }}</span></div>
    <p class="muted small">{{ strtoupper($provider->service_type) }} · {{ $provider->code }} · {{ strtoupper($provider->environment) }}</p>
    <p class="small" style="overflow-wrap:anywhere">{{ $provider->base_url }}</p>
    <p class="muted small">Last test: {{ $provider->last_tested_at?->diffForHumans() ?? 'Never' }} · {{ $provider->last_test_message ?: 'Not tested' }}</p>
    <div class="stack">
     <form method="post" action="{{ route('admin.api-providers.test',$provider) }}">@csrf<button class="btn btn-light btn-sm">Test Connection</button></form>
     <form method="post" action="{{ route('admin.api-providers.toggle',$provider) }}">@csrf<button class="btn btn-light btn-sm">{{ $provider->is_enabled?'Disable':'Enable' }}</button></form>
     <form method="post" action="{{ route('admin.api-providers.destroy',$provider) }}" onsubmit="return confirm('Delete this API provider and its saved credentials permanently?');">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete</button></form>
    </div>
   </article>
  @empty<p class="muted">No reseller API providers configured yet.</p>@endforelse
  {{ $providers->links() }}
 </section>
</div>
<script>
document.addEventListener('DOMContentLoaded',function(){
 const select=document.querySelector('[data-auth-select]');
 const update=()=>document.querySelectorAll('[data-auth-fields]').forEach(el=>{el.style.display=el.dataset.authFields===select.value?'block':'none'});
 if(select){select.addEventListener('change',update);update();}
});
</script>
@endsection
