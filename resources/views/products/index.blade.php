@extends('layouts.app')
@section('title','Hosting & Server Services')
@section('content')
<h1>Hosting, Domains & Servers</h1><p class="muted">Choose a service from the ResellNom catalog.</p>
<div class="grid" style="margin-top:20px">
@forelse($products as $product)
<article class="card"><div class="muted" style="text-transform:uppercase;font-size:11px;font-weight:900">{{ str_replace('_',' ',$product->type) }}</div><h2>{{ $product->name }}</h2><p class="muted">{{ $product->description }}</p><div style="font-size:25px;font-weight:900;margin:14px 0">{{ $product->currency }} {{ number_format((float)$product->price,2) }}</div><p class="muted">{{ str_replace('_',' ',$product->billing_cycle) }} · Setup {{ number_format((float)$product->setup_fee,2) }}</p><a class="btn" href="{{ auth()->check() ? route('orders.create',$product) : route('login') }}">Order service</a></article>
@empty<div class="card muted">No products are available at the moment.</div>
@endforelse
</div><div style="margin-top:20px">{{ $products->links() }}</div>
@endsection
