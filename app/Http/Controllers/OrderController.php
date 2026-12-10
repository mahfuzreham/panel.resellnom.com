<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use App\Services\CurrencyManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function create(Product $product): View
    {
        abort_unless($product->status === 'active', 404);

        return view('orders.create', compact('product'));
    }

    public function store(Request $request, Product $product, CurrencyManager $currencies): RedirectResponse
    {
        abort_unless($product->status === 'active', 404);
        $domainRules = $product->auto_provision && $product->module_name === 'whm'
            ? ['required', 'string', 'max:253']
            : ['nullable', 'string', 'max:253'];
        $data = $request->validate(['domain' => $domainRules]);

        $domain = isset($data['domain']) ? strtolower(rtrim(trim($data['domain']), '.')) : null;
        if ($product->auto_provision && $product->module_name === 'whm') {
            abort_unless($domain && filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false, 422, 'Enter a valid domain name.');
        }

        $user = $request->user();
        $order = DB::transaction(function () use ($product, $user, $domain, $currencies): Order {
            $currency = $user->currency ?: 'USD';
            $unitPrice = $currencies->convert((string) $product->price, $product->currency, $currency);
            $setupFee = $currencies->convert((string) $product->setup_fee, $product->currency, $currency);
            $total = bcadd($unitPrice, $setupFee, 2);
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'RN-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'status' => 'awaiting_payment',
                'subtotal' => $total,
                'tax_total' => '0.00',
                'total' => $total,
                'currency' => $currency,
                'idempotency_key' => (string) Str::uuid(),
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'description' => $product->name,
                'quantity' => 1,
                'unit_price' => $unitPrice,
                'setup_fee' => $setupFee,
                'line_total' => $total,
                'billing_cycle' => $product->billing_cycle,
                'domain' => $domain,
            ]);

            $invoice = Invoice::create([
                'user_id' => $user->id,
                'order_id' => $order->id,
                'invoice_number' => 'INV-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'status' => 'unpaid',
                'issue_date' => today(),
                'due_date' => today()->addDays(3),
                'subtotal' => $total,
                'tax_total' => '0.00',
                'total' => $total,
                'paid_total' => '0.00',
                'currency' => $product->currency,
            ]);

            $invoice->items()->create([
                'description' => $product->name.($domain ? ' — '.$domain : ''),
                'quantity' => 1,
                'unit_price' => $total,
                'line_total' => $total,
            ]);

            return $order;
        });

        return redirect()->route('dashboard')->with('status', 'Order '.$order->order_number.' created. Invoice generated and awaiting payment verification.');
    }
}
