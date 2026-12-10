@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="card" style="max-width:460px;margin:35px auto"><h1>Sign in</h1><p class="muted">Access your hosting, domains, invoices and services.</p>
<form method="post" action="{{ route('login') }}">@csrf
<label class="label">Email</label><input class="field" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
<label class="label">Password</label><input class="field" type="password" name="password" required autocomplete="current-password">
<label style="display:flex;gap:8px;margin:14px 0"><input type="checkbox" name="remember"> Remember me</label>
@error('email')<p class="error">{{ $message }}</p>@enderror
<button class="btn" type="submit">Sign in</button></form><p class="muted">New customer? <a href="{{ route('register') }}">Create an account</a></p></div>
@endsection
