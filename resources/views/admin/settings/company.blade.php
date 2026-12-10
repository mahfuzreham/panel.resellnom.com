@extends('layouts.app')
@section('title','Company Setup')
@section('content')
<style>.setup-wrap{max-width:1200px;margin:auto}.setup-head{margin-bottom:20px}.setup-head p{color:var(--muted);margin:5px 0}.setup-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}.setup-card{background:var(--surface);border:1px solid var(--border);border-radius:5px;padding:20px}.setup-card h2{font-size:17px;border-bottom:2px solid #2581b7;padding-bottom:10px}.setup-fields{display:grid;grid-template-columns:1fr 1fr;gap:0 14px}.setup-fields .full{grid-column:1/-1}.setup-note{font-size:12px;color:var(--muted)}@media(max-width:850px){.setup-grid{grid-template-columns:1fr}}@media(max-width:520px){.setup-fields{grid-template-columns:1fr}.setup-fields .full{grid-column:auto}}</style>
<div class="setup-wrap">
 <div class="setup-head"><div class="server-kicker">Configuration · General</div><h1>Company Setup</h1><p>Configure your billing company profile and outgoing mail server.</p></div>
 <form method="post" action="{{ route('admin.settings.company.update') }}">@csrf
 <div class="setup-grid">
  <section class="setup-card"><h2>Company Profile</h2><div class="setup-fields">
   <div class="full"><label class="label">Company / Brand Name</label><input class="field" name="company_name" value="{{ old('company_name',$settings['company.name'] ?? 'ResellNom') }}" required></div>
   <div class="full"><label class="label">Legal Company Name</label><input class="field" name="legal_name" value="{{ old('legal_name',$settings['company.legal_name'] ?? '') }}"></div>
   <div><label class="label">Company Email</label><input class="field" type="email" name="company_email" value="{{ old('company_email',$settings['company.email'] ?? '') }}" required></div>
   <div><label class="label">Phone / WhatsApp</label><input class="field" name="phone" value="{{ old('phone',$settings['company.phone'] ?? '') }}"></div>
   <div class="full"><label class="label">Website</label><input class="field" type="url" name="website" value="{{ old('website',$settings['company.website'] ?? '') }}" placeholder="https://example.com"></div>
   <div class="full"><label class="label">Logo URL</label><input class="field" type="url" name="logo_url" value="{{ old('logo_url',$settings['company.logo_url'] ?? '') }}" placeholder="https://example.com/logo.png"></div>
   <div class="full"><label class="label">Business Address</label><textarea class="field" name="address" rows="4">{{ old('address',$settings['company.address'] ?? '') }}</textarea></div>
  </div></section>
  <section class="setup-card"><h2>SMTP Mail Configuration</h2><div class="setup-fields">
   <div class="full"><label class="label">SMTP Host</label><input class="field" name="mail_host" value="{{ old('mail_host',$settings['mail.host'] ?? '') }}" placeholder="smtp.example.com"></div>
   <div><label class="label">Port</label><input class="field" type="number" name="mail_port" min="1" max="65535" value="{{ old('mail_port',$settings['mail.port'] ?? 587) }}"></div>
   <div><label class="label">Encryption</label><select class="field" name="mail_encryption"><option value="tls" @selected(($settings['mail.encryption'] ?? 'tls')==='tls')>STARTTLS / TLS</option><option value="ssl" @selected(($settings['mail.encryption'] ?? '')==='ssl')>SSL</option><option value="none" @selected(($settings['mail.encryption'] ?? '')==='none')>None</option></select></div>
   <div class="full"><label class="label">SMTP Username</label><input class="field" name="mail_username" value="{{ old('mail_username',$settings['mail.username'] ?? '') }}" autocomplete="username"></div>
   <div class="full"><label class="label">SMTP Password</label><input class="field" type="password" name="mail_password" value="" autocomplete="new-password" placeholder="{{ !empty($settings['mail.password']) ? 'Saved securely — leave blank to keep current password' : 'SMTP password' }}"><p class="setup-note">Password is encrypted before it is stored. Leave blank to retain the existing password.</p></div>
   <div><label class="label">From Email</label><input class="field" type="email" name="mail_from_address" value="{{ old('mail_from_address',$settings['mail.from_address'] ?? '') }}"></div>
   <div><label class="label">From Name</label><input class="field" name="mail_from_name" value="{{ old('mail_from_name',$settings['mail.from_name'] ?? '') }}"></div>
  </div></section>
 </div>
 <div class="stack" style="margin-top:16px"><button class="btn" type="submit">Save Company Settings</button></div>
 </form>
 <section class="setup-card" style="margin-top:18px"><h2>Test SMTP Delivery</h2><p class="setup-note">Save SMTP settings first, then send a test message to an address you control.</p><form method="post" action="{{ route('admin.settings.company.test-mail') }}" class="stack">@csrf<input class="field" style="max-width:360px" type="email" name="test_email" placeholder="you@example.com" required><button class="btn btn-light" type="submit">Send Test Email</button></form></section>
</div>
@endsection
