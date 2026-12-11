<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE transactions MODIFY source ENUM('manual','gateway','admin_credit','refund','wallet') NOT NULL DEFAULT 'manual'");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::table('transactions')->where('source', 'wallet')->update(['source' => 'admin_credit']);
        DB::statement("ALTER TABLE transactions MODIFY source ENUM('manual','gateway','admin_credit','refund') NOT NULL DEFAULT 'manual'");
    }
};
