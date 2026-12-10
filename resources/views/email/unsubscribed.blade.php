@extends('layouts.app')
@section('title','Email Preferences')
@section('content')
<div class="card" style="max-width:620px;margin:45px auto;text-align:center"><h1>Email preferences updated</h1><p class="muted">You have been unsubscribed from ResellNom marketing emails. You may still receive essential account, billing and service messages.</p><a class="btn btn-light" href="{{ route('products.index') }}">Return to website</a></div>
@endsection
