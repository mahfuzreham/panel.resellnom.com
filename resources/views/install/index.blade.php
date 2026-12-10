@extends('layouts.app')
@section('title','Installation wizard')
@section('content')
<style>
.install-shell{max-width:920px;margin:18px auto}.install-hero{padding:30px;background:linear-gradient(130deg,#101a2b,#1e3a68);border-radius:18px;color:white;margin-bottom:20px}.install-hero h1{color:white;font-size:clamp(27px,4vw,36px)}.install-hero p{color:#cbd5e1;margin:8px 0 0}.install-step{display:flex;align-items:center;gap:10px;margin:0 0 15px;font-size:12px;font-weight:850;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)}.install-step span{display:grid;place-items:center;width:28px;height:28px;border-radius:50%;background:var(--soft);color:var(--brand)}.install-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.install-field{min-width:0}.install-field.full{grid-column:1/-1}.install-actions{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding-top:18px;border-top:1px solid var(--border);margin-top:22px}.install-note{padding:13px 15px;background:var(--surface-2);border:1px solid var(--border);border-radius:10px;color:var(--muted);font-size:13px}@media(max-width:650px){.install-grid{grid-template-columns:1fr}.install-field.full{grid-column:auto}.install-hero{padding:22px}}
</style>
<div class="install-shell">
 <section class="install-hero"><div style="font-weight:900;letter-spacing:.1em;color:#93c5fd;font-size:12px">RESELLNOM · SETUP WIZARD</div><h1>Welcome to your new billing platform</h1><p>Complete these steps to configure your application, connect its database and create your administrator account.</p></section>
 @if($errors->has('installer'))<div class="alert alert-danger">{{ $errors->first('installer') }}</div>@endif
 <section class="card" style="margin-bottom:16px"><div class="install-step"><span>✓</span> PHP server requirements</div><div class="install-grid">
 @foreach($requirements as $label => $passed)<div class="install-field"><span class="form-label">{{ $label }}</span> <strong style="color:{{ $passed ? '#15803d' : (str_contains($label, 'recommended') ? '#b45309' : '#dc2626') }}">{{ $passed ? '✓ Enabled' : (str_contains($label, 'recommended') ? 'Optional' : '✕ Missing') }}</strong></div>@endforeach
 </div><p class="install-note" style="margin-top:14px">All required PHP extensions must be enabled before installation. GD and Zip are recommended, but optional.</p></section>
 <form method="POST" action="{{ route('install.run') }}">@csrf
 <section class="card" style="margin-bottom:16px"><div class="install-step"><span>1</span> Application settings</div><div class="install-grid">
 <div class="install-field full"><label class="form-label">Platform / company name</label><input class="form-control" name="app_name" value="{{ old('app_name','ResellNom Billing Platform') }}" required maxlength="100">@error('app_name')<p class="error">{{ $message }}</p>@enderror</div>
 <div class="install-field full"><label class="form-label">Installation URL</label><input class="form-control" type="url" name="app_url" value="{{ old('app_url', url('/')) }}" placeholder="https://billing.example.com" required>@error('app_url')<p class="error">{{ $message }}</p>@enderror</div>
 <div class="install-field full"><label class="form-label">Timezone</label><select class="form-select" name="timezone" required><option value="Asia/Dhaka" @selected(old('timezone','Asia/Dhaka')==='Asia/Dhaka')>Asia/Dhaka (Bangladesh)</option><option value="UTC" @selected(old('timezone')==='UTC')>UTC</option><option value="Europe/London" @selected(old('timezone')==='Europe/London')>Europe/London</option><option value="America/New_York" @selected(old('timezone')==='America/New_York')>America/New_York</option></select></div>
 </div></section>
 <section class="card" style="margin-bottom:16px"><div class="install-step"><span>2</span> Database configuration</div><div class="install-grid">
 <div class="install-field"><label class="form-label">Database host</label><input class="form-control" name="db_host" value="{{ old('db_host','127.0.0.1') }}" required></div>
 <div class="install-field"><label class="form-label">Database port</label><input class="form-control" type="number" name="db_port" min="1" max="65535" value="{{ old('db_port','3306') }}" required></div>
 <div class="install-field"><label class="form-label">Database name</label><input class="form-control" name="db_database" value="{{ old('db_database') }}" required></div>
 <div class="install-field"><label class="form-label">Database username</label><input class="form-control" name="db_username" value="{{ old('db_username') }}" required></div>
 <div class="install-field full"><label class="form-label">Database password</label><input class="form-control" type="password" name="db_password" autocomplete="new-password"></div>
 </div><p class="install-note" style="margin:14px 0 0">Create an empty MySQL/MariaDB database and assign its user full privileges before continuing. Existing application databases are not overwritten.</p></section>
 <section class="card"><div class="install-step"><span>3</span> Administrator account</div><div class="install-grid">
 <div class="install-field full"><label class="form-label">Administrator name</label><input class="form-control" name="admin_name" value="{{ old('admin_name') }}" required maxlength="150"></div>
 <div class="install-field full"><label class="form-label">Administrator email</label><input class="form-control" type="email" name="admin_email" value="{{ old('admin_email') }}" required></div>
 <div class="install-field"><label class="form-label">Password (minimum 12 characters)</label><input class="form-control" type="password" name="admin_password" required minlength="12" autocomplete="new-password"></div>
 <div class="install-field"><label class="form-label">Confirm password</label><input class="form-control" type="password" name="admin_password_confirmation" required minlength="12" autocomplete="new-password"></div>
 </div>
 <div class="install-actions"><span class="muted" style="font-size:12px">Installer locks automatically after successful setup.</span><button class="btn" type="submit" onclick="this.disabled=true;this.textContent='Installing…';this.form.submit()">Install ResellNom →</button></div>
 </section>
 </form>
</div>
@endsection