@extends('layouts.app')
@section('title','Hosting, Domains & Servers')
@section('content')
<style>
.home-landing{max-width:1180px;margin:0 auto}
.home-hero{position:relative;overflow:hidden;display:grid;grid-template-columns:minmax(0,1.15fr) minmax(260px,.85fr);gap:30px;align-items:center;padding:clamp(28px,5vw,64px);border-radius:24px;background:radial-gradient(circle at 85% 20%,#6d5df633,transparent 32%),linear-gradient(130deg,#111b35,#25216a 58%,#4c1d95);color:#fff;box-shadow:0 24px 60px #312e8130}
.home-hero h1{color:#fff;font-size:clamp(34px,5vw,54px);line-height:1.08;letter-spacing:-.05em;margin:13px 0 17px}.home-hero p{color:#dbe4ff;font-size:16px;max-width:590px;line-height:1.75}.home-kicker{display:inline-flex;align-items:center;gap:8px;border:1px solid #ffffff38;background:#ffffff12;padding:7px 12px;border-radius:999px;color:#e9e7ff;font-weight:750;font-size:12px;letter-spacing:.08em;text-transform:uppercase}.home-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:26px}.home-actions a{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:0 19px;border-radius:10px;text-decoration:none;font-weight:800}.home-primary{background:#fff;color:#35218c}.home-secondary{border:1px solid #ffffff65;color:#fff;background:#ffffff0d}.home-hero-art{min-height:240px;display:grid;place-items:center}.home-cloud{width:min(100%,330px);aspect-ratio:1.15;display:grid;place-items:center;border:1px solid #ffffff32;border-radius:34px;background:linear-gradient(145deg,#ffffff24,#ffffff08);box-shadow:inset 0 1px #ffffff30,0 25px 65px #080d2c55;transform:rotate(2deg)}.home-cloud-inner{width:78%;height:72%;border-radius:25px;background:linear-gradient(145deg,#a78bfa,#5b4bd6 52%,#283d94);display:grid;place-items:center;box-shadow:0 18px 45px #080d2c66;color:white;font-size:70px}
.home-section{margin:36px 0}.home-section-head{text-align:center;max-width:650px;margin:0 auto 22px}.home-section-head h2{font-size:clamp(24px,3vw,32px);margin-bottom:8px}.home-section-head p{color:var(--muted);line-height:1.7}.home-services{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px}.home-service{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:22px;box-shadow:var(--shadow)}.home-service-icon{width:46px;height:46px;border-radius:13px;background:var(--soft);display:grid;place-items:center;font-size:22px;margin-bottom:15px}.home-service h3{font-size:17px;margin-bottom:8px}.home-service p{color:var(--muted);font-size:13px;line-height:1.65;margin:0}.home-bottom{display:flex;justify-content:space-between;align-items:center;gap:20px;padding:25px 28px;border:1px solid var(--border);border-radius:18px;background:var(--surface)}.home-bottom h2{margin:0 0 5px;font-size:21px}.home-bottom p{margin:0;color:var(--muted)}.home-bottom a{white-space:nowrap}
@media(max-width:800px){.home-hero{grid-template-columns:1fr}.home-hero-art{min-height:180px}.home-cloud{width:230px}.home-cloud-inner{font-size:54px}.home-services{grid-template-columns:repeat(2,minmax(0,1fr))}.home-bottom{align-items:flex-start;flex-direction:column}}
@media(max-width:480px){.home-hero{padding:26px 20px}.home-services{grid-template-columns:1fr}.home-actions a{flex:1}.home-bottom{padding:21px}}
</style>
<div class="home-landing">
 <section class="home-hero">
  <div>
   <span class="home-kicker">ResellNom · Hosting · Domains · Servers</span>
   <h1>Everything you need to build online.</h1>
   <p>Reliable hosting and server solutions, domain services, simple billing and customer support — managed from one account.</p>
   <div class="home-actions">
    <a class="home-primary" href="{{ route('register') }}">Create Your Account <span aria-hidden="true">→</span></a>
    <a class="home-secondary" href="{{ route('login') }}">Client Login</a>
   </div>
   <p style="font-size:12px;margin-top:14px">Already have a ResellNom account? <a href="{{ route('login') }}" style="color:#fff;font-weight:800">Sign in here</a>.</p>
  </div>
  <div class="home-hero-art" aria-hidden="true"><div class="home-cloud"><div class="home-cloud-inner">☁</div></div></div>
 </section>
 <section class="home-section">
  <div class="home-section-head"><h2>Services for every stage</h2><p>Choose what you need today. Manage orders, renewals, invoices and support from your client area.</p></div>
  <div class="home-services">
   <article class="home-service"><div class="home-service-icon">▣</div><h3>Web Hosting</h3><p>Hosting plans for business websites, blogs and online stores.</p></article>
   <article class="home-service"><div class="home-service-icon">◎</div><h3>Domains</h3><p>Find and manage domain services from one place.</p></article>
   <article class="home-service"><div class="home-service-icon">▤</div><h3>VPS & Dedicated</h3><p>Virtual and dedicated server options for growing workloads.</p></article>
   <article class="home-service"><div class="home-service-icon">◇</div><h3>SSL & Security</h3><p>Certificate and security options to help protect your websites.</p></article>
  </div>
 </section>
 <section class="home-bottom">
  <div><h2>Ready to get started?</h2><p>Create an account to place an order and track your services.</p></div>
  <a class="btn" href="{{ route('products.index') }}">Explore Services</a>
 </section>
</div>
@endsection
