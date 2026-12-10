<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servers', function (Blueprint $table): void {
            $table->text('assigned_ips')->nullable()->after('ip_address');
            $table->decimal('monthly_cost', 12, 2)->default(0)->after('assigned_ips');
            $table->string('datacenter', 150)->nullable()->after('monthly_cost');
            $table->unsignedInteger('max_accounts')->nullable()->after('datacenter');
        });
    }

    public function down(): void
    {
        Schema::table('servers', function (Blueprint $table): void {
            $table->dropColumn(['assigned_ips', 'monthly_cost', 'datacenter', 'max_accounts']);
        });
    }
};
