<?php

namespace App\\Http\\Controllers;

use App\\Models\\Invoice;
use App\\Models\\Order;
use App\\Models\\Product;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Str;
use Illuminate\\View\\View;

class OrderController extends Controller
{
    public function create(Product $product): View
    {
        abort_unless($product->status === 'active', 404);
        return view('orders.create', compact('product'));
    }

    public function store(Product $product): RedirectResponse
    {
        abort_unless($product->status === 'active', 404);
        $user = request()->user();
        $order = DB::transaction(function () use ($product, $user): Order {
            $total = bcadd((string)$product->price, (string)$product->setup_fee, 2);
            $order = Order::create([
                'user_id'=>$user->id,
                'order_number'=>'RN-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'status'=>'awaiting_payment',
                'subtotal'=>$total,
                'tax_total'=>'0.00',
                'total'=>$total,
                'currency'=>$product->currency,
                'idempotency_key'=>(string) Str::uuid(),
            ]);
            $item = $order->items()->create([
                'product_id'=>$product->id,
                'description'=>$product->name,
                'quantity'=>1,
                'unit_price'=>$product->price,
                'setup_fee'=>$product->setup_fee,
                'line_total'=>$total,
                'billing_cycle'=>$product->billing_cycle,
            ]);
            $invoice = Invoice::create([
                'user_id'=>$user->id,
                'order_id'=>$order->id,
                'invoice_number'=>'INV-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'status'=>'unpaid',
                'issue_date'=>today(),
                'due_date'=>today()->addDays(3),
                'subtotal'=>$total,
                'tax_total'=>'0.00',
                'total'=>$total,
                'paid_total'=>'0.00',
                'currency'=>$product->currency,
            ]);
            $invoice->items()->create([
                'description'=>$product->name,
                'quantity'=>1,
                'unit_price'=>$total,
                'line_total'=>$total,
            ]);
            return $order;
        });

        return redirect()->route('dashboard')->with('status', 'Order '.$order->order_number.' created. Invoice generated and awaiting payment verification.');
    }
}
