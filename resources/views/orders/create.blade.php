@extends('layouts.app')
@section('title','Confirm order')
@section('content')
<div class="card" style="max-width:650px;margin:auto">
<h1>Confirm your order</h1>
<h2>{{ $product->name }}</h2>
<p class="muted">{{ $product->group_name }} · {{ str_replace('_',' ',$product->billing_cycle) }}</p>
<div style="font-size:28px;font-weight:900;margin:16px 0">{{ $product->currency }} {{ number_format((float)$product->price + (float)$product->setup_fee,2) }}</div>
<p class="muted">An invoice will be created. Provisioning will only start after payment is verified.</p>
<form method="post" action="{{ route('orders.store',$product) }}">@csrf
@if($product->auto_provision && $product->module_name === 'whm')
<label class="label">Domain name for your hosting account</label>
<input class="field" name="domain" value="{{ old('domain') }}" placeholder="example.com" required>
@error('domain')<p class="error">{{ $message }}</p>@enderror
@endif
<button class="btn" type="submit">Create order & invoice</button>
</form></div>
@endsection
