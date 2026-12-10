<?php

namespace App\\Http\\Controllers\\Admin;

use App\\Http\\Controllers\\Controller;
use App\\Models\\PaymentMethod;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Http\\Request;
use Illuminate\\View\\View;

class PaymentMethodController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()->role === 'admin', 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);
        $methods = PaymentMethod::orderBy('sort_order')->orderBy('name')->paginate(25);
        return view('admin.payment-methods.index', compact('methods'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $data = $request->validate([
            'name' => ['required','string','max:150'],
            'instructions' => ['nullable','string','max:5000'],
            'currencies' => ['nullable','string','max:500'],
            'sort_order' => ['nullable','integer','min:0','max:100000'],
            'status' => ['required','in:active,disabled'],
        ]);
        $currencies = collect(explode(',', strtoupper($data['currencies'] ?? 'BDT')))
            ->map(fn ($code) => trim($code))
            ->filter()
            ->unique()
            ->values();
        foreach ($currencies as $code) {
            abort_unless(preg_match('/^[A-Z]{3}$/', $code) === 1, 422, 'Currency codes must be three uppercase letters.');
        }

        PaymentMethod::create([
            'name' => $data['name'],
            'adapter' => 'manual',
            'instructions' => $data['instructions'] ?? null,
            'currencies' => $currencies->all(),
            'status' => $data['status'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.payment-methods.index')->with('status', 'Manual payment method saved.');
    }

    public function toggle(Request $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $paymentMethod->status = $paymentMethod->status === 'active' ? 'disabled' : 'active';
        $paymentMethod->save();
        return back()->with('status', 'Payment method status updated.');
    }
}
