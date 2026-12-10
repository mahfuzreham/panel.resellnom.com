<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->foreignId('server_id')->nullable()->after('module_name')->constrained('servers')->nullOnDelete();
            $table->string('package_name', 100)->nullable()->after('server_id');
        });

        Schema::table('order_items', function (Blueprint $table): void {
            $table->string('domain', 253)->nullable()->after('billing_cycle');
        });

        Schema::table('services', function (Blueprint $table): void {
            $table->timestamp('provisioning_started_at')->nullable()->after('provisioned_at');
            $table->unsignedInteger('provisioning_attempts')->default(0)->after('provisioning_started_at');
            $table->text('provisioning_error')->nullable()->after('provisioning_attempts');
            $table->unique('order_item_id');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->dropUnique(['order_item_id']);
            $table->dropColumn(['provisioning_started_at', 'provisioning_attempts', 'provisioning_error']);
        });
        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropColumn('domain');
        });
        Schema::table('products', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('server_id');
            $table->dropColumn('package_name');
        });
    }
};
