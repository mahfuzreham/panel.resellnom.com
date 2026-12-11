<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recurring_invoice_runs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->date('period_due_date');
            $table->foreignId('invoice_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->default('generated');
            $table->timestamps();
            $table->unique(['service_id', 'period_due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recurring_invoice_runs');
    }
};
