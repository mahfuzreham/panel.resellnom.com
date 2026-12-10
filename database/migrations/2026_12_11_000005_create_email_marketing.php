<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('marketing_opt_in')->default(false)->after('status');
            $table->string('marketing_unsubscribe_token', 64)->nullable()->unique()->after('marketing_opt_in');
        });

        Schema::create('email_campaigns', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 160);
            $table->string('subject', 255);
            $table->longText('body_html');
            $table->enum('status', ['draft','sent','failed'])->default('draft');
            $table->unsignedInteger('recipient_count')->default(0);
            $table->unsignedInteger('sent_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_campaigns');
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['marketing_unsubscribe_token']);
            $table->dropColumn(['marketing_opt_in','marketing_unsubscribe_token']);
        });
    }
};
