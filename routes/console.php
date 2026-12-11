<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
Artisan::command('platform:about', function (): void {
    $this->info('ResellNom · RN 1.0.1');
    $this->info('Standalone hosting and billing platform');
})->purpose('Display platform identity and version');

Schedule::command('billing:generate-recurring-invoices')->dailyAt('01:10')->withoutOverlapping();
