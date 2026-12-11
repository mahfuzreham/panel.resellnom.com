@extends('layouts.app')
@section('title','Create account')
@section('content')
<div class="card" style="max-width:460px;margin:35px auto"><h1>Create your account</h1><p class="muted">Register to order hosting, domains and servers.</p>
<form method="post" action="{{ route('register') }}">@csrf
<input type="hidden" name="ref" value="{{ request('ref') }}">
<label class="label">Full name</label><input class="field" name="name" value="{{ old('name') }}" required maxlength="150">
@error('name')<p class="error">{{ $message }}</p>@enderror
<label class="label">Email address</label><input class="field" type="email" name="email" value="{{ old('email') }}" required>
@error('email')<p class="error">{{ $message }}</p>@enderror
<label class="label">Country</label><select class="field" name="country_code" required><option value="BD" @selected(old('country_code','BD')==='BD')>Bangladesh — BDT</option><option value="US" @selected(old('country_code')==='US')>United States — USD</option><option value="GB" @selected(old('country_code')==='GB')>United Kingdom — USD</option><option value="XX" @selected(old('country_code')==='XX')>Other country — USD</option></select><p class="muted" style="font-size:12px">Bangladesh defaults to BDT. Other countries default to USD.</p>
<label class="label">Password</label><input class="field" type="password" name="password" required minlength="12">
<label class="label">Confirm password</label><input class="field" type="password" name="password_confirmation" required minlength="12">
@error('password')<p class="error">{{ $message }}</p>@enderror
<label style="display:flex;gap:9px;align-items:flex-start;margin:16px 0;font-size:12px;color:var(--muted)"><input type="checkbox" name="marketing_opt_in" value="1" @checked(old('marketing_opt_in')) style="margin-top:3px"> I agree to receive product updates, offers and service announcements by email. I can unsubscribe anytime.</label>
<button class="btn" type="submit">Create account</button></form></div>
@endsection
