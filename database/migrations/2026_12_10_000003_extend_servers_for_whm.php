<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servers', function (Blueprint $table): void {
            $table->unsignedSmallInteger('port')->default(2087)->after('hostname');
            $table->string('panel_type', 30)->default('cpanel')->after('module_name');
            $table->string('username', 100)->default('root')->after('panel_type');
            $table->timestamp('last_checked_at')->nullable()->after('status');
            $table->text('last_check_message')->nullable()->after('last_checked_at');
        });
    }

    public function down(): void
    {
        Schema::table('servers', function (Blueprint $table): void {
            $table->dropColumn(['port', 'panel_type', 'username', 'last_checked_at', 'last_check_message']);
        });
    }
};
