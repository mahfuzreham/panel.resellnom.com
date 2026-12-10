<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('server_groups', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('description', 255)->nullable();
            $table->boolean('fill_active')->default(false);
            $table->timestamps();
        });

        Schema::create('server_group_server', function (Blueprint $table): void {
            $table->foreignId('server_group_id')->constrained('server_groups')->cascadeOnDelete();
            $table->foreignId('server_id')->constrained('servers')->cascadeOnDelete();
            $table->primary(['server_group_id', 'server_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('server_group_server');
        Schema::dropIfExists('server_groups');
    }
};
