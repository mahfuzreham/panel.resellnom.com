<?php

namespace App\Services\Provisioning;

use App\Jobs\ProvisionHostingService;
use App\Models\Invoice;
use App\Models\Service;

class PaidInvoiceProvisioner
{
    private function initialDueDate(string $cycle): ?string
    {
        $date = now();
        return match ($cycle) {
            'monthly' => $date->addMonthNoOverflow()->toDateString(),
            'quarterly' => $date->addMonthsNoOverflow(3)->toDateString(),
            'semi_annually' => $date->addMonthsNoOverflow(6)->toDateString(),
            'annually' => $date->addYearNoOverflow()->toDateString(),
            'biennially' => $date->addYearsNoOverflow(2)->toDateString(),
            'triennially' => $date->addYearsNoOverflow(3)->toDateString(),
            default => null,
        };
    }

    public function dispatchIfPaid(int $invoiceId): void
    {
        $invoice = Invoice::with(['order.items.product'])->find($invoiceId);
        if (! $invoice || $invoice->status !== 'paid' || ! $invoice->order) {
            return;
        }

        $serviceIds = [];
        $hasProvisionableItems = false;

        foreach ($invoice->order->items as $item) {
            $product = $item->product;
            if (! $product || ! $product->auto_provision || $product->module_name !== 'whm') {
                continue;
            }

            $hasProvisionableItems = true;
            $service = Service::firstOrCreate(
                ['order_item_id' => $item->id],
                [
                    'user_id' => $invoice->user_id,
                    'product_id' => $product->id,
                    'server_id' => $product->server_id,
                    'domain' => $item->domain,
                    'status' => 'pending',
                    'recurring_amount' => $item->unit_price,
                    'currency' => $invoice->currency,
                    'billing_cycle' => $item->billing_cycle,
                    'next_due_date' => $this->initialDueDate($item->billing_cycle),
                ]
            );

            if (in_array($service->status, ['pending', 'provisioning', 'provision_failed'], true)) {
                $serviceIds[] = $service->id;
            }
        }

        if (! $hasProvisionableItems) {
            $invoice->order->update(['status' => 'paid']);
            return;
        }

        $invoice->order->update(['status' => $serviceIds === [] ? 'active' : 'provisioning']);

        foreach (array_unique($serviceIds) as $serviceId) {
            ProvisionHostingService::dispatch($serviceId)->afterCommit();
        }

        $unresolved = Service::whereHas('orderItem', fn ($query) => $query->where('order_id', $invoice->order_id))
            ->whereIn('status', ['pending', 'provisioning', 'provision_failed'])
            ->exists();

        if (! $unresolved) {
            $invoice->order->update(['status' => 'active']);
        }
    }
}
