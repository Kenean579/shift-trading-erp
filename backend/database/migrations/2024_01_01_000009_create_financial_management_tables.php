<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 10.1 tax_rules
        Schema::create('tax_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->unique();
            $table->text('description')->nullable();
            $table->smallInteger('priority')->default(0);
            $table->boolean('is_active')->default(true);
            $table->jsonb('conditions');
            $table->string('tax_type', 20); // percentage, fixed
            $table->decimal('tax_rate', 8, 4);
            $table->string('applies_to', 20)->default('line_item');
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->timestampsTz();
        });

        // 10.2 transaction_taxes
        Schema::create('transaction_taxes', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_type', 100);
            $table->bigInteger('transaction_id');
            $table->foreignId('tax_rule_id')->constrained('tax_rules');
            $table->decimal('tax_amount', 15, 2);
            $table->decimal('tax_rate_applied', 8, 4);
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['transaction_type', 'transaction_id']);
        });

        // 11.1 expenses
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('cascade');
            $table->text('description');
            $table->decimal('amount', 15, 2);
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6);
            $table->date('expense_date');
            $table->foreignId('category_id')->constrained('categories'); // type='expense'
            $table->string('linked_transaction_type', 100)->nullable();
            $table->bigInteger('linked_transaction_id')->nullable();
            $table->unsignedBigInteger('receipt_file_id')->nullable(); // FK to files(id) - will link later if files table exists
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestampTz('created_at')->useCurrent();
            $table->index('branch_id');
            $table->index('expense_date');
            $table->index('category_id');
        });

        // 12.1 commission_rules
        Schema::create('commission_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users'); // salesperson
            $table->string('type', 20); // percentage_of_sales, percentage_of_profit, fixed_per_item
            $table->decimal('rate', 8, 4);
            $table->decimal('min_target', 15, 2)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        // 12.2 commissions_earned
        Schema::create('commissions_earned', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('sales_order_id')->nullable()->constrained('sales_orders');
            $table->foreignId('invoice_id')->nullable()->constrained('invoices');
            $table->decimal('amount', 15, 2);
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6)->nullable();
            $table->string('status', 20); // calculated, approved, paid
            $table->timestampTz('calculated_at')->useCurrent();
            $table->index('user_id');
        });

        // 13.1 assets
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->foreignId('category_id')->constrained('categories'); // type='asset'
            $table->date('purchase_date');
            $table->decimal('purchase_cost', 15, 2);
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6)->nullable();
            $table->smallInteger('useful_life_years');
            $table->decimal('salvage_value', 15, 2)->default(0);
            $table->decimal('current_value', 15, 2)->nullable();
            $table->string('status', 20); // active, fully_depreciated, disposed
            $table->text('notes')->nullable();
            $table->timestampsTz();
        });

        // 13.2 asset_depreciation
        Schema::create('asset_depreciation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->date('depreciation_date');
            $table->decimal('amount', 15, 2);
            $table->decimal('accumulated', 15, 2);
            $table->text('notes')->nullable();
            $table->timestampTz('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_depreciation');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('commissions_earned');
        Schema::dropIfExists('commission_rules');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('transaction_taxes');
        Schema::dropIfExists('tax_rules');
    }
};
