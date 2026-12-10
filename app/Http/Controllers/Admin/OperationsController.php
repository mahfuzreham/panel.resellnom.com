<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OperationsController extends Controller
{
    private function guard(Request $request): void
    {
        abort_unless(in_array($request->user()->role, ['admin', 'staff'], true), 403);
    }

    private function filters(Request $request, $query)
    {
        if ($status = trim((string) $request->query('status'))) {
            $query->where('status', $status);
        }
        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($builder) use ($q): void {
                $builder->whereHas('user', fn ($user) => $user->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
                if (is_numeric($q)) {
                    $builder->orWhere('id', (int) $q);
                }
            });
        }
        return $query;
    }

    public function orders(Request $request): View
    {
        $this->guard($request);
        $orders = $this->filters($request, Order::with(['user','items.product']))->latest()->paginate(25)->withQueryString();
        $rows = $orders->getCollection()->map(fn ($o) => [
            'reference' => $o->order_number, 'client' => $o->user?->name ?? 'Deleted client',
            'description' => $o->items->pluck('description')->filter()->take(2)->implode(', ') ?: '—',
            'status' => $o->status, 'amount' => $o->currency.' '.number_format((float) $o->total, 2),
            'date' => $o->created_at?->format('Y-m-d H:i'), 'id' => $o->id,
        ]);
        return view('admin.operations.list', ['title'=>'Orders','description'=>'Review customer orders and their current processing state.','rows'=>$rows,'records'=>$orders,'statuses'=>['pending','awaiting_payment','paid','provisioning','active','failed','cancelled'],'kind'=>'orders']);
    }

    public function invoices(Request $request): View
    {
        $this->guard($request);
        $records = $this->filters($request, Invoice::with('user'))->latest()->paginate(25)->withQueryString();
        $rows = $records->getCollection()->map(fn ($i) => [
            'reference'=>$i->invoice_number,'client'=>$i->user?->name ?? 'Deleted client','description'=>'Due '.$i->due_date?->format('Y-m-d'),
            'status'=>$i->status,'amount'=>$i->currency.' '.number_format((float)$i->total,2),
            'date'=>$i->issue_date?->format('Y-m-d'),'id'=>$i->id,
        ]);
        return view('admin.operations.list',['title'=>'Invoices','description'=>'Browse issued invoices, due dates and outstanding balances.','rows'=>$rows,'records'=>$records,'statuses'=>['unpaid','partially_paid','paid','overdue','cancelled','refunded'],'kind'=>'invoices']);
    }

    public function transactions(Request $request): View
    {
        $this->guard($request);
        $records = $this->filters($request, Transaction::with(['user','invoice','paymentMethod']))->latest()->paginate(25)->withQueryString();
        $rows = $records->getCollection()->map(fn ($t) => [
            'reference'=>$t->transaction_id ?: 'TX-'.$t->id,'client'=>$t->user?->name ?? 'Deleted client',
            'description'=>($t->paymentMethod?->name ?? ucfirst($t->source)).' · '.($t->invoice?->invoice_number ?? 'No invoice'),
            'status'=>$t->status,'amount'=>$t->currency.' '.number_format((float)$t->amount,2),
            'date'=>$t->created_at?->format('Y-m-d H:i'),'id'=>$t->id,
        ]);
        return view('admin.operations.list',['title'=>'Transactions','description'=>'Payment ledger for manual and gateway transactions.','rows'=>$rows,'records'=>$records,'statuses'=>['pending','completed','failed','refunded'],'kind'=>'transactions']);
    }

    public function services(Request $request): View
    {
        $this->guard($request);
        $records = $this->filters($request, Service::with(['user','product','server']))->latest()->paginate(25)->withQueryString();
        $rows = $records->getCollection()->map(fn ($s) => [
            'reference'=>'SVC-'.$s->id,'client'=>$s->user?->name ?? 'Deleted client',
            'description'=>($s->product?->name ?? 'Service').' · '.($s->domain ?: ($s->server?->name ?? 'No domain')),
            'status'=>$s->status,'amount'=>$s->currency.' '.number_format((float)$s->recurring_amount,2),
            'date'=>$s->next_due_date?->format('Y-m-d') ?? '—','id'=>$s->id,
        ]);
        return view('admin.operations.list',['title'=>'Services','description'=>'Provisioned hosting and other customer services.','rows'=>$rows,'records'=>$records,'statuses'=>['pending','active','suspended','terminated','cancelled','provisioning','provision_failed'],'kind'=>'services']);
    }

    public function reports(Request $request): View
    {
        $this->guard($request);
        $from = $request->date('from') ?? now()->startOfMonth();
        $to = $request->date('to') ?? now();
        abort_if($from->gt($to), 422, 'Start date must be before end date.');
        $paid = Transaction::where('status','completed')->whereBetween('created_at',[$from->startOfDay(),$to->endOfDay()]);
        $revenue = (clone $paid)->selectRaw('currency, SUM(amount) as total, COUNT(*) as count')->groupBy('currency')->get();
        $metrics = [
            'orders'=>Order::whereBetween('created_at',[$from,$to->copy()->endOfDay()])->count(),
            'invoices'=>Invoice::whereBetween('created_at',[$from,$to->copy()->endOfDay()])->count(),
            'clients'=>\App\Models\User::whereIn('role',['client','reseller'])->whereBetween('created_at',[$from,$to->copy()->endOfDay()])->count(),
            'active_services'=>Service::where('status','active')->count(),
            'overdue_invoices'=>Invoice::where('status','overdue')->count(),
        ];
        return view('admin.operations.reports',compact('from','to','revenue','metrics'));
    }
}