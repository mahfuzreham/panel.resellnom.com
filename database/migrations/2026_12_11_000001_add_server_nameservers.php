<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servers', function (Blueprint $table): void {
            $table->string('nameserver1', 253)->nullable()->after('ip_address');
            $table->string('nameserver2', 253)->nullable()->after('nameserver1');
        });
    }

    public function down(): void
    {
        Schema::table('servers', function (Blueprint $table): void {
            $table->dropColumn(['nameserver1', 'nameserver2']);
        });
    }
};
