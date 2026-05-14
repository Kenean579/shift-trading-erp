<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 9.1 sales_returns
        Schema::create('sales_returns', function (Blueprint $table) {
            $table->id();
            $table->string('return_number', 50)->unique();
            $table->foreignId('order_id')->nullable()->constrained('sales_orders');
            $table->foreignId('invoice_id')->nullable()->constrained('invoices');
            $table->foreignId('customer_id')->constrained('customers');
            $table->date('return_date');
            $table->text('reason')->nullable();
            $table->string('status', 20); // pending, approved, completed
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->constrained('users');
            $table->timestampsTz();
        });

        // 9.2 sales_return_items
        Schema::create('sales_return_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('return_id')->constrained('sales_returns')->onDelete('cascade');
            $table->foreignId('order_item_id')->nullable()->constrained('sales_order_items');
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId('batch_id')->nullable()->constrained('batches');
            $table->decimal('quantity_returned', 12, 3);
            $table->foreignId('unit_id')->constrained('units');
            $table->decimal('refund_amount_per_unit', 15, 2)->nullable();
            $table->timestampsTz();
        });

        // 9.3 credit_notes
        Schema::create('credit_notes', function (Blueprint $table) {
            $table->id();
            $table->string('credit_note_number', 50)->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('invoice_id')->nullable()->constrained('invoices');
            $table->foreignId('return_id')->nullable()->constrained('sales_returns');
            $table->date('issue_date');
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6)->nullable();
            $table->decimal('total_amount', 15, 2);
            $table->text('reason')->nullable();
            $table->string('status', 20); // draft, issued, applied
            $table->foreignId('created_by')->constrained('users');
            $table->timestampsTz();
            $table->index('customer_id');
        });

        // 9.4 credit_note_items
        Schema::create('credit_note_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credit_note_id')->constrained('credit_notes')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->decimal('quantity', 12, 3)->nullable();
            $table->decimal('unit_price', 15, 2)->nullable();
            $table->decimal('line_total', 15, 2)->nullable();
            $table->timestampsTz();
        });

        // 9.5 refunds
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('return_id')->constrained('sales_returns');
            $table->foreignId('payment_id')->nullable()->constrained('payments');
            $table->foreignId('credit_note_id')->nullable()->constrained('credit_notes');
            $table->decimal('amount', 15, 2);
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6)->nullable();
            $table->date('refund_date');
            $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods');
            $table->string('reference_number', 255)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestampTz('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('credit_note_items');
        Schema::dropIfExists('credit_notes');
        Schema::dropIfExists('sales_return_items');
        Schema::dropIfExists('sales_returns');
    }
};
