<!doctype html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="color-scheme" content="light dark">
<title>@yield('title', config('app.name')) · ResellNom</title>
<style>
:root{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:#172033;background:#f4f7fb;font-synthesis:none;text-rendering:optimizeLegibility;--bg:#f4f7fb;--surface:#fff;--surface-2:#f8fafc;--text:#172033;--muted:#64748b;--border:#e5eaf1;--brand:#2563eb;--brand-dark:#1d4ed8;--soft:#eff6ff;--danger:#b91c1c;--success:#166534;--shadow:0 10px 30px rgba(15,23,42,.06)}
:root[data-theme=dark]{color-scheme:dark;--bg:#0b1220;--surface:#111c2e;--surface-2:#172338;--text:#e5edf8;--muted:#9aabc2;--border:#26364d;--brand:#60a5fa;--brand-dark:#3b82f6;--soft:#172d4b;--danger:#fca5a5;--success:#86efac;--shadow:0 10px 30px rgba(0,0,0,.18)}
*{box-sizing:border-box}html{min-height:100%;background:var(--bg)}body{margin:0;min-height:100vh;background:var(--bg);color:var(--text);font-size:14px;line-height:1.55}a{color:var(--brand);text-underline-offset:3px}button,input,select,textarea{font:inherit}.top{position:sticky;top:0;z-index:20;background:#101a2b;color:#fff;padding:0 max(20px,calc((100% - 1180px)/2));min-height:68px;display:flex;align-items:center;justify-content:space-between;gap:18px;box-shadow:0 4px 18px #0f172a18}.brand{font-size:22px;font-weight:900;letter-spacing:-.7px;color:#fff;text-decoration:none;white-space:nowrap}.brand span{color:#60a5fa}.nav{display:flex;align-items:center;justify-content:flex-end;gap:8px;flex-wrap:wrap}.nav a,.nav button{color:#dbeafe;text-decoration:none;background:transparent;border:0;border-radius:8px;padding:9px 11px;font:inherit;font-weight:650;cursor:pointer}.nav a:hover,.nav button:hover{background:#ffffff14;color:#fff}.nav form{margin:0}.theme-toggle{border:1px solid #ffffff35!important}.wrap,.container{width:min(1180px,100%);margin:30px auto;padding:0 20px}.container{max-width:1180px}.card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:21px;box-shadow:var(--shadow);color:var(--text)}.grid,.row{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,230px),1fr));gap:17px}.muted,.text-secondary{color:var(--muted)!important}.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:40px;background:var(--brand);color:white!important;text-decoration:none;border:1px solid var(--brand);padding:9px 15px;border-radius:9px;font-weight:750;cursor:pointer;transition:background .15s,border-color .15s,transform .15s}.btn:hover{background:var(--brand-dark);border-color:var(--brand-dark)}.btn:focus-visible,a:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible,button:focus-visible{outline:3px solid #93c5fd;outline-offset:2px}.btn-light,.btn-outline-primary,.btn-outline-secondary{background:var(--soft);color:var(--brand)!important;border-color:var(--border)}.btn-light:hover,.btn-outline-primary:hover,.btn-outline-secondary:hover{background:var(--brand);color:white!important}.btn-success{background:#15803d;border-color:#15803d}.btn-outline-danger{background:transparent;color:var(--danger)!important;border-color:#ef444455}.btn-sm{min-height:32px;padding:6px 10px;font-size:12px}.field,.form-control,.form-select{display:block;width:100%;min-height:42px;padding:10px 12px;border:1px solid var(--border);border-radius:9px;background:var(--surface);color:var(--text);font:inherit}.field:focus,.form-control:focus,.form-select:focus{border-color:var(--brand);outline:3px solid #3b82f620}.label,.form-label{display:block;font-size:13px;font-weight:750;margin:14px 0 6px;color:var(--text)}textarea.field,textarea.form-control{min-height:90px;resize:vertical}.alert{padding:12px 15px;border-radius:10px;background:#dcfce7;color:#166534;margin:14px 0;border:1px solid #bbf7d0}.alert-info{background:#eff6ff;color:#1e40af;border-color:#bfdbfe}.alert-warning{background:#fffbeb;color:#92400e;border-color:#fde68a}.alert-danger{background:#fef2f2;color:#991b1b;border-color:#fecaca}.error{color:var(--danger);font-size:13px}.table-responsive{width:100%;overflow-x:auto;border:1px solid var(--border);border-radius:12px}.table{width:100%;border-collapse:collapse;text-align:left;color:var(--text);margin:0}.table th,.table td{padding:12px 13px;border-bottom:1px solid var(--border);vertical-align:middle;white-space:normal}.table thead th{font-size:11px;text-transform:uppercase;letter-spacing:.055em;color:var(--muted);background:var(--surface-2);font-weight:800}.table tbody tr:last-child td{border-bottom:0}.table tbody tr:hover{background:var(--surface-2)}table{max-width:100%}h1,h2,h3{letter-spacing:-.035em;line-height:1.2;margin-top:0;color:var(--text)}h1{font-size:clamp(25px,4vw,32px);margin-bottom:8px}h2{font-size:20px;margin-bottom:12px}h3,.h3{font-size:22px}.h5{font-size:17px}.small,small{font-size:12px}.mb-0{margin-bottom:0}.mb-2{margin-bottom:8px}.mb-3{margin-bottom:16px}.mt-2{margin-top:8px}.mt-3{margin-top:16px}.mt-4{margin-top:24px}.py-4{padding-top:24px;padding-bottom:24px}.p-3{padding:16px}.p-3.border{border:1px solid var(--border);border-radius:12px}.rounded{border-radius:10px}.border{border:1px solid var(--border)}.d-none{display:none!important}.d-flex{display:flex}.flex-column{flex-direction:column}.gap-1{gap:5px}.gap-3{gap:16px}.align-middle td,.align-middle th{vertical-align:middle}.text-center{text-align:center}.text-secondary{color:var(--muted)}.form-label{margin-top:0}.card-body{padding:20px}.container.py-4{padding-top:24px;padding-bottom:24px}.pagination{display:flex;gap:6px;list-style:none;padding:14px 0;margin:0;flex-wrap:wrap}.pagination a,.pagination span{display:block;padding:7px 11px;border:1px solid var(--border);border-radius:8px;text-decoration:none;background:var(--surface);color:var(--text)}.pagination .active span{background:var(--brand);color:white;border-color:var(--brand)}hr{border:0;border-top:1px solid var(--border)}details summary{color:var(--brand)}input[type=checkbox]{width:16px;height:16px;accent-color:var(--brand)}.stack{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
@media(max-width:760px){.top{position:static;align-items:flex-start;padding:14px 16px;flex-direction:column;gap:8px}.nav{justify-content:flex-start;width:100%;gap:3px}.nav a,.nav button{padding:8px}.wrap,.container{margin:20px auto;padding:0 14px}.card{padding:17px}.grid,.row{grid-template-columns:1fr}.table th,.table td{padding:10px;font-size:12px}.btn{min-height:38px}.nav form{display:inline-flex}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;transition:none!important}}
</style>
</head>
<body>
<header class="top">
<a class="brand" href="{{ auth()->check() ? route('dashboard') : route('products.index') }}">Resell<span>Nom</span></a>
<nav class="nav" aria-label="Main navigation">
<a href="{{ route('products.index') }}">Services</a>
@auth
<a href="{{ route('dashboard') }}">Dashboard</a>
@if(in_array(auth()->user()->role, ['admin','staff'], true))
<a href="{{ route('admin.products.index') }}">Products</a><a href="{{ route('admin.servers.index') }}">Servers</a><a href="{{ route('admin.payments.index') }}">Payments</a><a href="{{ route('admin.payment-methods.index') }}">Gateways</a>
@endif
<button class="theme-toggle" type="button" id="theme-toggle" aria-label="Toggle color theme">☾ Theme</button>
<form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Logout</button></form>
@else
<a href="{{ route('login') }}">Login</a><a href="{{ route('register') }}">Create account</a>
<button class="theme-toggle" type="button" id="theme-toggle" aria-label="Toggle color theme">☾ Theme</button>
@endauth
</nav>
</header>
<main class="wrap">
@if(session('status'))<div class="alert" role="status">{{ session('status') }}</div>@endif
@if($errors->any())<div class="alert alert-danger" role="alert"><strong>Please check the following:</strong><ul style="margin:7px 0 0;padding-left:20px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main>
<script>
(function(){
 const root=document.documentElement, key='resellnom-theme';
 let saved='light'; try{saved=localStorage.getItem(key)||'light'}catch(e){}
 root.dataset.theme=saved==='dark'?'dark':'light';
 document.querySelectorAll('#theme-toggle').forEach(button=>{
  const update=()=>{button.textContent=root.dataset.theme==='dark'?'☀ Light':'☾ Dark';button.setAttribute('aria-pressed',String(root.dataset.theme==='dark'))};
  update();button.addEventListener('click',()=>{root.dataset.theme=root.dataset.theme==='dark'?'light':'dark';try{localStorage.setItem(key,root.dataset.theme)}catch(e){}update()});
 });
})();
</script>
</body></html>