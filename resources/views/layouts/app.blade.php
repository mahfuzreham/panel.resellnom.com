<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', config('app.name')) · ResellNom</title>
<style>
:root{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:#172033;background:#f4f6fa}*{box-sizing:border-box}body{margin:0}.top{background:#111827;color:white;padding:17px max(20px,calc((100% - 1180px)/2));display:flex;align-items:center;justify-content:space-between;gap:16px}.brand{font-size:21px;font-weight:900}.brand span{color:#60a5fa}.nav{display:flex;align-items:center;gap:14px}.nav a,.nav button{color:#e5e7eb;text-decoration:none;background:none;border:0;font:inherit;cursor:pointer}.wrap{max-width:1180px;margin:28px auto;padding:0 18px}.muted{color:#64748b}.card{background:white;border:1px solid #e5eaf1;border-radius:15px;padding:20px;box-shadow:0 8px 25px #0f172a0a}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px}.btn{display:inline-block;background:#172033;color:white;text-decoration:none;border:0;padding:11px 15px;border-radius:8px;font-weight:800;cursor:pointer}.btn-light{background:#eaf2ff;color:#1d4ed8}.field{display:block;width:100%;padding:11px;border:1px solid #d8dee9;border-radius:8px;font:inherit}.label{display:block;font-size:13px;font-weight:800;margin:13px 0 6px}.alert{padding:12px 15px;border-radius:9px;background:#dcfce7;color:#166534;margin:14px 0}.error{color:#b91c1c;font-size:13px}@media(max-width:600px){.top{padding:15px 18px}.nav{gap:8px;font-size:13px}.wrap{margin:20px auto}}
</style>
</head><body>
<header class="top"><a class="brand" href="{{ auth()->check() ? route('dashboard') : route('products.index') }}" style="color:white;text-decoration:none">Resell<span>Nom</span></a>
<nav class="nav"><a href="{{ route('products.index') }}">Services</a>@auth<a href="{{ route('dashboard') }}">Dashboard</a><form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Logout</button></form>@else<a href="{{ route('login') }}">Login</a><a href="{{ route('register') }}">Register</a>@endauth</nav></header>
<main class="wrap">@if(session('status'))<div class="alert">{{ session('status') }}</div>@endif @yield('content')</main>
</body></html>
