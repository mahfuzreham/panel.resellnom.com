@extends('layouts.app')
@section('title','Currency Settings')
@section('content')
<div class="admin-page-heading"><div><h1>Currency Settings</h1><p>USD is the base currency. Rates mean 1 USD equals the configured amount.</p></div></div>
<form method="post" action="{{ route('admin.currencies.update') }}" class="card">@csrf
<div class="table-responsive"><table class="table"><thead><tr><th>Code</th><th>Name</th><th>Symbol</th><th>Rate per USD</th><th>Enabled</th></tr></thead><tbody>
@foreach($config['currencies'] as $code=>$v)<tr><td>{{ $code }}</td><td><input class="field" name="currencies[{{ $code }}][name]" value="{{ $v['name'] }}" required></td><td><input class="field" name="currencies[{{ $code }}][symbol]" value="{{ $v['symbol'] }}" required></td><td><input class="field" type="number" step="0.000001" min="0.000001" name="currencies[{{ $code }}][rate]" value="{{ $v['rate'] }}" required {{ $code==='USD'?'readonly':'' }}></td><td><input type="checkbox" name="currencies[{{ $code }}][enabled]" value="1" @checked($code==='USD'||($v['enabled']??true)) {{ $code==='USD'?'disabled':'' }}></td></tr>@endforeach
</tbody></table></div>
<h2>Country mapping</h2><p class="muted">Country codes not listed default to USD.</p>
@foreach($config['country_map'] as $country=>$currency)<label class="label">{{ $country }}</label><select class="field" name="country_map[{{ $country }}]">@foreach($config['currencies'] as $code=>$v)<option value="{{ $code }}" @selected($currency===$code)>{{ $code }} — {{ $v['name'] }}</option>@endforeach</select>@endforeach
<button class="btn" style="margin-top:16px">Save Currency Settings</button></form>
@endsection