<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 7.1 shipments
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_number', 50)->unique();
            $table->foreignId('order_id')->nullable()->constrained('sales_orders');
            $table->string('carrier', 100)->nullable();
            $table->string('tracking_number', 100)->nullable();
            $table->date('shipping_date');
            $table->date('estimated_delivery')->nullable();
            $table->date('actual_delivery')->nullable();
            $table->string('origin_port', 100)->nullable();
            $table->string('destination_port', 100)->nullable();
            $table->string('container_number', 100)->nullable();
            $table->string('bill_of_lading', 100)->nullable();
            $table->string('status', 20); // planned, in_transit, delivered
            $table->text('notes')->nullable();
            $table->timestampsTz();
            $table->index('order_id');
        });

        // 7.2 shipment_items (4NF Refactor)
        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->foreignId('order_item_id')->constrained('sales_order_items');
            $table->decimal('quantity_shipped', 12, 3);
            $table->timestampsTz();
        });

        // 7.3 shipping_costs
        Schema::create('shipping_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments');
            $table->text('description')->nullable();
            $table->decimal('amount', 15, 2);
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6)->nullable();
            $table->date('cost_date');
            $table->timestampTz('created_at')->useCurrent();
        });

        // 8.1 invoices
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('set null');
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('order_id')->nullable()->constrained('sales_orders');
            $table->foreignId('customer_id')->constrained('customers');
            $table->date('issue_date');
            $table->date('due_date');
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6);
            $table->decimal('subtotal', 15, 2)->nullable();
            $table->decimal('tax_total', 15, 2)->nullable();
            $table->decimal('discount_total', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2);
            $table->string('status', 20); // draft, unpaid, partially_paid, paid, cancelled
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->constrained('users');
            $table->timestampsTz();
            $table->index('branch_id');
            $table->index('order_id');
            $table->index('customer_id');
            $table->index('status');
        });

        // 8.2 invoice_items (4NF Refactor)
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->string('item_type'); // Product or Batch
            $table->unsignedBigInteger('item_id');
            $table->decimal('quantity', 12, 3);
            $table->foreignId('unit_id')->constrained('units');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->nullable();
            $table->decimal('line_total', 15, 2);
            $table->foreignId('original_order_item_id')->nullable()->constrained('sales_order_items');
            $table->timestampsTz();
            $table->index(['item_id', 'item_type']);
        });

        // 8.3 payments
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices');
            $table->decimal('amount', 15, 2);
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6);
            $table->date('payment_date');
            $table->foreignId('payment_method_id')->constrained('payment_methods');
            $table->string('reference_number', 255)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestampTz('created_at')->useCurrent();
            $table->index('invoice_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('shipping_costs');
        Schema::dropIfExists('shipment_items');
        Schema::dropIfExists('shipments');
    }
};
