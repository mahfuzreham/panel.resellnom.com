<?php

use Illuminate\\Support\\Facades\\Artisan;

Artisan::command('platform:about', function (): void {
    $this->info('ResellNom Standalone Hosting & Billing Platform');
})->purpose('Display platform identity');
