<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Service;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class GenerateRecurringInvoices extends Command
{
    protected $signature = 'billing:generate-recurring-invoices {--due-days=0 : Include services due within this many days}';
    protected $description = 'Generate idempotent renewal invoices for active recurring services';

    public function handle(): int
    {
        $days = max(0, min(30, (int) $this->option('due-days')));
        $cutoff = today()->addDays($days);
        $created = 0;
        $skipped = 0;
        $failed = 0;

        Service::query()
            ->where('status', 'active')
            ->whereNotNull('next_due_date')
            ->whereDate('next_due_date', '<=', $cutoff)
            ->orderBy('id')
            ->chunkById(100, function ($services) use (&$created, &$skipped, &$failed): void {
                foreach ($services as $candidate) {
                    try {
                        $result = DB::transaction(function () use ($candidate): string {
                            $service = Service::whereKey($candidate->id)->lockForUpdate()->first();
                            if (! $service || $service->status !== 'active' || ! $service->next_due_date) {
                                return 'skipped';
                            }

                            $period = $service->next_due_date->toDateString();
                            if (Invoice::where('user_id', $service->user_id)
                                ->where('status', '!=', 'cancelled')
                                ->whereHas('items', fn ($q) => $q->where('description', 'like', '%Service renewal SVC-'.$service->id.'%'))
                                ->exists()) {
                                return 'skipped';
                            }

                            $amount = (string) $service->recurring_amount;
                            if (bccomp($amount, '0.00', 2) <= 0) {
                                return 'skipped';
                            }

                            $invoice = Invoice::create([
                                'user_id' => $service->user_id,
                                'order_id' => null,
                                'invoice_number' => 'INV-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                                'status' => 'unpaid',
                                'issue_date' => today(),
                                'due_date' => today()->addDays(7),
                                'subtotal' => $amount,
                                'tax_total' => '0.00',
                                'total' => $amount,
                                'paid_total' => '0.00',
                                'currency' => $service->currency,
                            ]);

                            $invoice->items()->create([
                                'description' => 'Service renewal SVC-'.$service->id.' — '.($service->domain ?: $service->product?->name ?: 'Service').' (period '.$period.')',
                                'quantity' => 1,
                                'unit_price' => $amount,
                                'line_total' => $amount,
                            ]);

                            DB::table('recurring_invoice_runs')->insert([
                                'service_id' => $service->id,
                                'period_due_date' => $period,
                                'invoice_id' => $invoice->id,
                                'status' => 'generated',
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);

                            $service->next_due_date = $this->nextDueDate($service->next_due_date, $service->billing_cycle);
                            $service->save();

                            return 'created';
                        });

                        $result === 'created' ? $created++ : $skipped++;
                    } catch (Throwable $exception) {
                        report($exception);
                        $failed++;
                        $this->error('Service #'.$candidate->id.': '.$exception->getMessage());
                    }
                }
            });

        $this->info("Recurring invoices generated: {$created}; skipped: {$skipped}; failed: {$failed}.");
        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function nextDueDate(\Illuminate\Support\Carbon $date, string $cycle): \Illuminate\Support\Carbon
    {
        return match ($cycle) {
            'monthly' => $date->copy()->addMonthNoOverflow(),
            'quarterly' => $date->copy()->addMonthsNoOverflow(3),
            'semi_annually' => $date->copy()->addMonthsNoOverflow(6),
            'annually' => $date->copy()->addYearNoOverflow(),
            'biennially' => $date->copy()->addYearsNoOverflow(2),
            'triennially' => $date->copy()->addYearsNoOverflow(3),
            default => $date->copy()->addMonthNoOverflow(),
        };
    }
}
