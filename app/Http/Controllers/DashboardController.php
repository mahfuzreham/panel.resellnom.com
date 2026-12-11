<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\ClientDomain;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $isAdmin = in_array($user->role, ['admin', 'staff'], true);
        $completed = Transaction::query()->where('status', 'completed')->where('currency', 'BDT');
        $today = (clone $completed)->whereDate('created_at', today())->sum('amount');
        $month = (clone $completed)->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->sum('amount');
        $year = (clone $completed)->whereYear('created_at', now()->year)->sum('amount');
        $all = (clone $completed)->sum('amount');

        return view('dashboard', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'productCount' => $isAdmin ? Product::count() : Product::where('status', 'active')->count(),
            'orderCount' => $isAdmin ? Order::count() : $user->orders()->count(),
            'invoiceCount' => $isAdmin ? Invoice::whereIn('status', ['unpaid', 'overdue'])->count() : $user->invoices()->whereIn('status', ['unpaid', 'overdue'])->count(),
            'serviceCount' => $isAdmin ? Service::where('status', 'active')->count() : $user->services()->where('status', 'active')->count(),
            'domainCount' => Schema::hasTable('client_domains') ? ($isAdmin ? ClientDomain::count() : ClientDomain::where('user_id', $user->id)->count()) : 0,
            'openTicketCount' => $isAdmin ? SupportTicket::where('status', '!=', 'closed')->count() : SupportTicket::where('user_id', $user->id)->where('status', '!=', 'closed')->count(),
            'dueInvoicesTotal' => $isAdmin ? Invoice::where('currency', $user->currency ?: 'BDT')->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])->sum(DB::raw('total - paid_total')) : $user->invoices()->where('currency', $user->currency ?: 'BDT')->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])->sum(DB::raw('total - paid_total')),
            'recentInvoices' => $isAdmin ? Invoice::with('user')->latest()->limit(8)->get() : $user->invoices()->latest()->limit(8)->get(),
            'recentServices' => $isAdmin ? collect() : Service::with(['product', 'server'])->where('user_id', $user->id)->where('status', 'active')->latest()->limit(3)->get(),
            'pendingPayments' => $isAdmin ? \App\Models\PaymentSubmission::where('review_status', 'pending')->count() : 0,
            'pendingOrders' => $isAdmin ? Order::whereIn('status', ['pending', 'awaiting_payment'])->count() : 0,
            'pendingActions' => $isAdmin ? Service::whereIn('status', ['provisioning', 'provision_failed'])->count() : 0,
            'overdueInvoices' => $isAdmin ? Invoice::where('status', 'overdue')->count() : 0,
            'failedServices' => $isAdmin ? Service::where('status', 'provision_failed')->count() : 0,
            'invoicesToday' => $isAdmin ? Invoice::whereDate('created_at', today())->count() : 0,
            'paymentsToday' => $isAdmin ? (clone $completed)->whereDate('created_at', today())->count() : 0,
            'revenueToday' => $isAdmin ? $today : 0,
            'revenueMonth' => $isAdmin ? $month : 0,
            'revenueYear' => $isAdmin ? $year : 0,
            'revenueAll' => $isAdmin ? $all : 0,
            'clientCount' => $isAdmin ? User::whereIn('role', ['client', 'reseller'])->count() : 0,
            'activeClients' => $isAdmin ? User::whereIn('role', ['client', 'reseller'])->where('status', 'active')->count() : 0,
        ]);
    }
}
