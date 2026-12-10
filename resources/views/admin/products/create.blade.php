@extends('layouts.app')
@section('title','Create Product')
@section('content')
<div class="card" style="max-width:760px;margin:auto"><h1>Create product</h1><form method="post" action="{{ route('admin.products.store') }}">@csrf
<label class="label">Product name</label><input class="field" name="name" value="{{ old('name') }}" required>
@error('name')<p class="error">{{ $message }}</p>@enderror
<label class="label">Product group</label><input class="field" name="group_name" value="{{ old('group_name','Shared Hosting') }}" required>
<label class="label">Type</label><select class="field" name="type">@foreach(['shared_hosting'=>'Shared Hosting','reseller_hosting'=>'Reseller Hosting','vps'=>'VPS','dedicated_server'=>'Dedicated Server','domain'=>'Domain','ssl'=>'SSL','other'=>'Other'] as $key=>$label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select>
<label class="label">Description</label><textarea class="field" name="description" rows="4">{{ old('description') }}</textarea>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr))"><div><label class="label">Setup fee</label><input class="field" type="number" name="setup_fee" min="0" step="0.01" value="{{ old('setup_fee','0.00') }}" required></div><div><label class="label">Price</label><input class="field" type="number" name="price" min="0" step="0.01" value="{{ old('price','0.00') }}" required></div><div><label class="label">Currency</label><input class="field" name="currency" value="{{ old('currency','BDT') }}" pattern="[A-Z]{3}" maxlength="3" required></div></div>
<label class="label">Billing cycle</label><select class="field" name="billing_cycle">@foreach(['one_time','monthly','quarterly','semi_annually','annually','biennially','triennially'] as $cycle)<option value="{{ $cycle }}">{{ ucfirst(str_replace('_',' ',$cycle)) }}</option>@endforeach</select>
<label class="label">Status</label><select class="field" name="status"><option value="draft">Draft</option><option value="active">Active</option><option value="hidden">Hidden</option></select>
<button class="btn" style="margin-top:18px" type="submit">Save product</button> <a class="btn btn-light" href="{{ route('admin.products.index') }}">Cancel</a>
</form></div>
@endsection
