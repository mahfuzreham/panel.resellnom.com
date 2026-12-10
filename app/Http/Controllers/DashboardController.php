<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $isAdmin = in_array($user->role, ['admin', 'staff'], true);

        return view('dashboard', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'productCount' => $isAdmin ? \App\Models\Product::count() : \App\Models\Product::where('status', 'active')->count(),
            'orderCount' => $isAdmin ? \App\Models\Order::count() : $user->orders()->count(),
            'invoiceCount' => $isAdmin ? \App\Models\Invoice::whereIn('status', ['unpaid', 'overdue'])->count() : $user->invoices()->whereIn('status', ['unpaid', 'overdue'])->count(),
            'serviceCount' => $isAdmin ? Service::where('status', 'active')->count() : $user->services()->where('status', 'active')->count(),
            'recentInvoices' => $isAdmin ? \App\Models\Invoice::with('user')->latest()->limit(8)->get() : $user->invoices()->latest()->limit(8)->get(),
            'recentServices' => $isAdmin ? collect() : Service::with(['product', 'server'])->where('user_id', $user->id)->latest()->limit(10)->get(),
        ]);
    }
}
