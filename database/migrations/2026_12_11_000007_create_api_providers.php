<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_providers', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 160);
            $table->string('code', 80)->unique();
            $table->enum('service_type', ['domain','hosting','both'])->default('both');
            $table->string('base_url', 1000);
            $table->string('test_path', 500)->nullable();
            $table->enum('auth_type', ['bearer','api_key_header','basic','custom_header','none'])->default('bearer');
            $table->string('auth_header', 120)->nullable();
            $table->json('credentials')->nullable();
            $table->json('settings')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->string('environment', 20)->default('sandbox');
            $table->timestamp('last_tested_at')->nullable();
            $table->string('last_test_status', 20)->nullable();
            $table->text('last_test_message')->nullable();
            $table->timestamps();
            $table->index(['service_type','is_enabled']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_providers');
    }
};
