@extends('layouts.app')
@section('title','Admin Products')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap"><div><h1>Product Catalog</h1><p class="muted">Manage hosting, VPS, dedicated server, domain and SSL products.</p></div><a class="btn" href="{{ route('admin.products.create') }}">Add product</a></div>
<div class="card" style="margin-top:18px;overflow:auto"><table style="width:100%;border-collapse:collapse;text-align:left"><thead><tr><th>Name</th><th>Type</th><th>Price</th><th>Cycle</th><th>Provisioning</th><th>Status</th></tr></thead><tbody>
@forelse($products as $product)
<tr>
<td style="padding:12px">{{ $product->name }}</td>
<td>{{ str_replace('_',' ',$product->type) }}</td>
<td>{{ $product->currency }} {{ number_format((float)$product->price,2) }}</td>
<td>{{ str_replace('_',' ',$product->billing_cycle) }}</td>
<td>@if($product->auto_provision)<strong>WHM</strong><div class="muted">{{ $product->server?->name ?? 'Server not set' }} · {{ $product->package_name }}</div>@else<span class="muted">Manual</span>@endif</td>
<td>{{ ucfirst($product->status) }}</td>
</tr>
@empty<tr><td colspan="6" style="padding:12px" class="muted">No products created.</td></tr>@endforelse
</tbody></table><div style="margin-top:15px">{{ $products->links() }}</div></div>
@endsection
