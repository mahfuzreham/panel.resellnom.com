<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('email_campaigns', function (Blueprint $table): void {
            $table->unsignedInteger('queued_count')->default(0)->after('recipient_count');
            $table->timestamp('completed_at')->nullable()->after('sent_at');
        });

        Schema::table('email_campaigns', function (Blueprint $table): void {
            $table->string('status', 20)->default('draft')->change();
        });

        Schema::create('email_campaign_recipients', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('email_campaign_id')->constrained('email_campaigns')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('email');
            $table->enum('status', ['queued','sent','failed','skipped'])->default('queued');
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->unique(['email_campaign_id','email']);
            $table->index(['email_campaign_id','status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_campaign_recipients');
        Schema::table('email_campaigns', function (Blueprint $table): void {
            $table->dropColumn(['queued_count','completed_at']);
            $table->enum('status', ['draft','sent','failed'])->default('draft')->change();
        });
    }
};
