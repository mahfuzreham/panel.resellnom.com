<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class ClientController extends Controller {
 private function guard(Request $request): void { abort_unless(in_array($request->user()->role,['admin','staff'],true),403); }
 public function index(Request $request): View {
  $this->guard($request); $query=User::whereIn('role',['client','reseller']);
  if($q=trim((string)$request->query('q'))) $query->where(fn($b)=>$b->where('name','like',"%$q%")->orWhere('email','like',"%$q%")->orWhere('phone','like',"%$q%")->orWhere('company_name','like',"%$q%"));
  if(in_array($status=$request->query('status'),['active','pending','suspended'],true)) $query->where('status',$status);
  $clients=$query->withCount(['orders','services','invoices'])->latest()->paginate(25)->withQueryString();
  return view('admin.clients.index',compact('clients'));
 }
 public function show(Request $request,User $client): View {
  $this->guard($request); abort_unless(in_array($client->role,['client','reseller'],true),404);
  $client->load(['orders'=>fn($q)=>$q->latest()->limit(10),'invoices'=>fn($q)=>$q->latest()->limit(10),'services'=>fn($q)=>$q->with('product','server')->latest()->limit(10)]);
  return view('admin.clients.show',compact('client'));
 }
 public function updateStatus(Request $request,User $client): RedirectResponse {
  $this->guard($request); abort_unless(in_array($client->role,['client','reseller'],true),404);
  $data=$request->validate(['status'=>['required','in:active,pending,suspended']]);
  abort_if($client->id===$request->user()->id,422,'You cannot change your own account status.');
  $client->update($data); return back()->with('status','Client status updated.');
 }
}