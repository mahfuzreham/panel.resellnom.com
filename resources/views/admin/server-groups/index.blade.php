@extends('layouts.app')
@section('title','Server Groups')
@section('content')
<style>
.sg-wrap{max-width:1200px;margin:0 auto}.sg-head{display:flex;justify-content:space-between;align-items:flex-end;gap:15px;margin-bottom:20px}.sg-head h1{margin:0 0 5px}.sg-head p{margin:0;color:var(--muted)}.sg-grid{display:grid;grid-template-columns:minmax(280px,.75fr) minmax(400px,1.25fr);gap:18px;align-items:start}.sg-card{background:var(--surface);border:1px solid var(--border);border-radius:5px;padding:18px}.sg-card h2{font-size:17px;margin:0 0 15px}.sg-form{display:grid;gap:10px}.sg-form label{font-size:12px;font-weight:750}.sg-form .field{margin-top:5px}.sg-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}.sg-item{padding:14px 0;border-bottom:1px solid var(--border)}.sg-item:last-child{border-bottom:0}.sg-item-top{display:flex;justify-content:space-between;gap:12px;align-items:center}.sg-item strong{font-size:14px}.sg-meta{font-size:12px;color:var(--muted);margin-top:4px}.sg-actions{display:flex;gap:7px;flex-wrap:wrap;margin-top:10px}.sg-actions form{margin:0}.sg-actions .btn{font-size:12px;padding:6px 10px;min-height:32px}.sg-check{display:flex;align-items:center;gap:8px;font-size:12px}.sg-edit{display:none;margin-top:12px;padding:12px;background:var(--surface-2);border:1px solid var(--border)}.sg-edit:target{display:block}@media(max-width:800px){.sg-grid{grid-template-columns:1fr}}@media(max-width:520px){.sg-row{grid-template-columns:1fr}.sg-head{align-items:flex-start;flex-direction:column}}
</style>
<div class="sg-wrap">
 <div class="sg-head"><div><div class="server-kicker">Infrastructure · WHMCS-style configuration</div><h1>Server Groups</h1><p>Group hosting nodes by location, service type, or provisioning pool.</p></div><a class="btn btn-light" href="{{ route('admin.servers.index') }}">← Servers</a></div>
 <div class="sg-grid">
  <section class="sg-card"><h2>Create server group</h2>
   <form class="sg-form" method="post" action="{{ route('admin.server-groups.store') }}">@csrf
    <label>Group name<input class="field" name="name" required placeholder="Bangladesh Shared Hosting"></label>
    <label>Description<input class="field" name="description" placeholder="BDIX cPanel servers"></label>
    <label class="sg-check"><input type="checkbox" name="fill_active" value="1"> Prefer active servers in this group</label>
    <button class="btn" type="submit">Add server group</button>
   </form>
  </section>
  <section class="sg-card"><h2>Configured server groups <span class="muted">({{ $groups->count() }})</span></h2>
   @forelse($groups as $group)
    <div class="sg-item">
     <div class="sg-item-top"><strong>{{ $group->name }}</strong><span class="status">{{ $group->servers_count }} servers</span></div>
     <div class="sg-meta">{{ $group->description ?: 'No description' }} · {{ $group->fill_active ? 'Active servers preferred' : 'Manual server selection' }}</div>
     <div class="sg-actions"><a class="btn btn-light" href="#edit-group-{{ $group->id }}">Edit</a>
      <form method="post" action="{{ route('admin.server-groups.destroy',$group) }}" onsubmit="return confirm('Delete this group? The servers will remain configured.');">@csrf @method('DELETE')<button class="btn btn-outline-danger" type="submit">Delete group</button></form>
     </div>
     <div class="sg-edit" id="edit-group-{{ $group->id }}">
      <form class="sg-form" method="post" action="{{ route('admin.server-groups.update',$group) }}">@csrf @method('PUT')
       <label>Group name<input class="field" name="name" required value="{{ $group->name }}"></label>
       <label>Description<input class="field" name="description" value="{{ $group->description }}"></label>
       <label class="sg-check"><input type="checkbox" name="fill_active" value="1" {{ $group->fill_active ? 'checked' : '' }}> Prefer active servers</label>
       <button class="btn" type="submit">Save group</button>
      </form>
     </div>
    </div>
   @empty<p class="muted">No groups configured. Create your first server group.</p>@endforelse
  </section>
 </div>
</div>
@endsection
