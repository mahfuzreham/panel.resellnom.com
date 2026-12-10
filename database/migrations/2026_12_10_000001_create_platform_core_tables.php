<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'staff', 'reseller', 'client'])->default('client');
            $table->enum('status', ['active', 'pending', 'suspended'])->default('active');
            $table->string('phone', 40)->nullable();
            $table->string('company_name')->nullable();
            $table->char('currency', 3)->default('BDT');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table): void {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('group_name', 100)->default('General');
            $table->enum('type', ['shared_hosting','reseller_hosting','vps','dedicated_server','domain','ssl','other'])->default('other');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('setup_fee', 18, 2)->default(0);
            $table->decimal('price', 18, 2)->default(0);
            $table->char('currency', 3)->default('BDT');
            $table->enum('billing_cycle', ['one_time','monthly','quarterly','semi_annually','annually','biennially','triennially'])->default('monthly');
            $table->boolean('auto_provision')->default(false);
            $table->string('module_name')->nullable();
            $table->enum('status', ['draft','active','hidden','retired'])->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['status','type']);
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('order_number')->unique();
            $table->enum('status', ['pending','awaiting_payment','paid','provisioning','active','failed','cancelled'])->default('awaiting_payment');
            $table->decimal('subtotal', 18, 2);
            $table->decimal('tax_total', 18, 2)->default(0);
            $table->decimal('total', 18, 2);
            $table->char('currency', 3)->default('BDT');
            $table->string('idempotency_key')->nullable()->unique();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->string('description');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 18, 2);
            $table->decimal('setup_fee', 18, 2)->default(0);
            $table->decimal('line_total', 18, 2);
            $table->string('billing_cycle', 30);
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('invoice_number')->unique();
            $table->enum('status', ['unpaid','partially_paid','paid','overdue','cancelled','refunded'])->default('unpaid');
            $table->date('issue_date');
            $table->date('due_date');
            $table->decimal('subtotal', 18, 2);
            $table->decimal('tax_total', 18, 2)->default(0);
            $table->decimal('total', 18, 2);
            $table->decimal('paid_total', 18, 2)->default(0);
            $table->char('currency', 3)->default('BDT');
            $table->timestamps();
            $table->index(['user_id','status']);
            $table->index(['status','due_date']);
        });

        Schema::create('invoice_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->string('description');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 18, 2);
            $table->decimal('line_total', 18, 2);
            $table->timestamps();
        });

        Schema::create('payment_methods', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('adapter')->default('manual');
            $table->text('instructions')->nullable();
            $table->text('credentials')->nullable();
            $table->json('currencies')->nullable();
            $table->enum('status', ['active','disabled'])->default('disabled');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('payment_method_id')->nullable()->constrained()->nullOnDelete();
            $table->string('transaction_id')->nullable();
            $table->decimal('amount', 18, 2);
            $table->char('currency', 3)->default('BDT');
            $table->enum('status', ['pending','completed','failed','refunded'])->default('pending');
            $table->enum('source', ['manual','gateway','admin_credit','refund'])->default('manual');
            $table->string('gateway_reference')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('idempotency_key')->nullable()->unique();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['user_id','status']);
        });

        Schema::create('servers', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('hostname');
            $table->string('ip_address', 45)->nullable();
            $table->string('module_name')->default('manual');
            $table->text('credentials')->nullable();
            $table->enum('status', ['active','disabled','maintenance'])->default('disabled');
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('server_id')->nullable()->constrained()->nullOnDelete();
            $table->string('domain')->nullable();
            $table->string('username')->nullable();
            $table->text('credentials')->nullable();
            $table->enum('status', ['pending','active','suspended','terminated','cancelled','provisioning','provision_failed'])->default('pending');
            $table->decimal('recurring_amount', 18, 2)->default(0);
            $table->char('currency', 3)->default('BDT');
            $table->string('billing_cycle', 30);
            $table->date('next_due_date')->nullable();
            $table->timestamp('provisioned_at')->nullable();
            $table->timestamps();
            $table->index(['user_id','status']);
            $table->index(['status','next_due_date']);
        });

        Schema::create('platform_settings', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->longText('value')->nullable();
            $table->boolean('is_secret')->default(false);
            $table->timestamps();
        });

        Schema::create('cache', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });
        Schema::create('cache_locks', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
        Schema::create('jobs', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });
        Schema::create('failed_jobs', function (Blueprint $table): void {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        foreach (['failed_jobs','jobs','cache_locks','cache','platform_settings','services','servers','transactions','payment_methods','invoice_items','invoices','order_items','orders','products','sessions','password_reset_tokens','users'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
