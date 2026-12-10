<?php

namespace App\Services\Provisioning;

use App\Jobs\ProvisionHostingService;
use App\Models\Invoice;
use App\Models\Service;

class PaidInvoiceProvisioner
{
    public function dispatchIfPaid(int $invoiceId): void
    {
        $invoice = Invoice::with(['order.items.product'])->find($invoiceId);
        if (! $invoice || $invoice->status !== 'paid' || ! $invoice->order) {
            return;
        }

        $serviceIds = [];

        foreach ($invoice->order->items as $item) {
            $product = $item->product;
            if (! $product || ! $product->auto_provision || $product->module_name !== 'whm') {
                continue;
            }

            $service = Service::firstOrCreate(
                ['order_item_id' => $item->id],
                [
                    'user_id' => $invoice->user_id,
                    'product_id' => $product->id,
                    'server_id' => $product->server_id,
                    'domain' => $item->domain,
                    'status' => 'pending',
                    'recurring_amount' => $product->price,
                    'currency' => $product->currency,
                    'billing_cycle' => $item->billing_cycle,
                ]
            );

            if (! in_array($service->status, ['active', 'suspended', 'terminated', 'cancelled'], true)) {
                $serviceIds[] = $service->id;
            }
        }

        if ($serviceIds === []) {
            $invoice->order->update(['status' => 'paid']);
            return;
        }

        // Set this before dispatch so the synchronous queue driver cannot overwrite
        // a completed job's "active" order state with "provisioning".
        $invoice->order->update(['status' => 'provisioning']);

        foreach ($serviceIds as $serviceId) {
            ProvisionHostingService::dispatch($serviceId)->afterCommit();
        }

        $remaining = Service::whereHas('orderItem', fn ($query) => $query->where('order_id', $invoice->order_id))
            ->where('status', '!=', 'active')
            ->exists();

        if (! $remaining) {
            $invoice->order->update(['status' => 'active']);
        }
    }
}
