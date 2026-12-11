@extends('layouts.app')
@section('title','Account Details')
@section('content')
<div class="client-dash" style="max-width:900px">
 <div class="client-welcome"><div><h1>Account Details</h1><p>Update your contact and company information.</p></div></div>
 <section class="client-panel">
  <div class="client-panel-head"><div class="client-panel-title"><span class="client-panel-icon">♙</span><h2>Personal Information</h2></div></div>
  <form method="post" action="{{ route('client.account.update') }}">
   @csrf @method('PUT')
   <label class="label" for="account-name">Full name</label><input class="field" id="account-name" name="name" value="{{ old('name',$user->name) }}" required maxlength="120">
   <label class="label" for="account-email">Email address</label><input class="field" id="account-email" type="email" value="{{ $user->email }}" disabled><small class="muted">Email changes are disabled until email verification is configured.</small>
   <label class="label" for="account-phone">Phone / WhatsApp</label><input class="field" id="account-phone" name="phone" value="{{ old('phone',$user->phone) }}" maxlength="40">
   <label class="label" for="account-company">Company name</label><input class="field" id="account-company" name="company_name" value="{{ old('company_name',$user->company_name) }}" maxlength="160">
   <div style="display:flex;justify-content:flex-end;margin-top:18px"><button class="btn" type="submit">Save Account Details</button></div>
  </form>
 </section>
</div>
@endsection
