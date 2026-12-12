<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
            'adapter' => ['required','in:manual,shurjopay,stripe'],
            'name' => ['required','string','max:150'],
            'instructions' => ['nullable','string','max:5000'],
            'currencies' => ['required','string','max:100'],
            'sort_order' => ['nullable','integer','min:0','max:100000'],
            'status' => ['required','in:active,disabled'],
            'credentials.username' => ['required_if:adapter,shurjopay','nullable','string','max:150'],
            'credentials.password' => ['required_if:adapter,shurjopay','nullable','string','max:500'],
            'credentials.prefix' => ['required_if:adapter,shurjopay','nullable','string','max:5','regex:/^[A-Za-z0-9]+$/'],
            'credentials.environment' => ['required_if:adapter,shurjopay','nullable','in:sandbox,live'],
            'credentials.secret_key' => ['required_if:adapter,stripe','nullable','string','max:255','starts_with:sk_test_,sk_live_'],
            'credentials.webhook_secret' => ['required_if:adapter,stripe','nullable','string','max:255','starts_with:whsec_'],
            'credentials.customer_address' => ['nullable','string','max:255'],
            'credentials.customer_city' => ['nullable','string','max:100'],
            'credentials.customer_post_code' => ['nullable','string','max:30'],
        ]);

        $currencies = collect(explode(',', strtoupper($data['currencies'])))
            ->map(fn ($code) => trim($code))->filter()->unique()->values();

        foreach ($currencies as $code) {
            abort_unless(preg_match('/^[A-Z]{3}$/', $code) === 1, 422, 'Currency codes must be three uppercase letters.');
            if ($data['adapter'] === 'shurjopay') {
                abort_unless(in_array($code, ['BDT','USD'], true), 422, 'ShurjoPay supports BDT and USD only.');
            }
            if ($data['adapter'] === 'stripe') {
                $unsupported = ['BIF','CLP','DJF','GNF','JPY','KMF','KRW','MGA','PYG','RWF','UGX','VND','VUV','XAF','XOF','XPF','BHD','JOD','KWD','OMR','TND'];
                abort_unless(! in_array($code, $unsupported, true), 422, 'This billing release supports two-decimal Stripe currencies only.');
            }
        }

        $credentials = match ($data['adapter']) {
            'shurjopay' => [
                'username' => $data['credentials']['username'],
                'password' => $data['credentials']['password'],
                'prefix' => $data['credentials']['prefix'],
                'environment' => $data['credentials']['environment'],
                'customer_address' => $data['credentials']['customer_address'] ?? 'Bangladesh',
                'customer_city' => $data['credentials']['customer_city'] ?? 'Dhaka',
                'customer_post_code' => $data['credentials']['customer_post_code'] ?? '1200',
            ],
            'stripe' => [
                'secret_key' => $data['credentials']['secret_key'],
                'webhook_secret' => $data['credentials']['webhook_secret'],
            ],
            default => null,
        };

        PaymentMethod::create([
            'name' => $data['name'],
            'adapter' => $data['adapter'],
            'instructions' => $data['adapter'] === 'manual' ? ($data['instructions'] ?? null) : null,
            'credentials' => $credentials,
            'currencies' => $currencies->all(),
            'status' => $data['status'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.payment-methods.index')->with('status', 'Payment method saved. Gateway secrets are encrypted at rest.');
    }

    public function toggle(Request $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $paymentMethod->status = $paymentMethod->status === 'active' ? 'disabled' : 'active';
        $paymentMethod->save();
        return back()->with('status', 'Payment method status updated.');
    }
}
