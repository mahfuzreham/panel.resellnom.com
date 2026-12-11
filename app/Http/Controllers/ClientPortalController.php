<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientPortalController extends Controller
{
    public function services(Request $request): View
    {
        return view('client.services', [
            'services' => $request->user()->services()->with(['product', 'server'])->latest()->paginate(15),
        ]);
    }

    public function invoices(Request $request): View
    {
        return view('client.invoices', [
            'invoices' => $request->user()->invoices()->latest()->paginate(15),
        ]);
    }
}
