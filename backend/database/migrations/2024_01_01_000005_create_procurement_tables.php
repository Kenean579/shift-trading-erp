<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 5.1 suppliers
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 255);
            $table->string('contact_person', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('phone', 50)->nullable();
            $table->text('address')->nullable();
            $table->string('tax_id', 100)->unique()->nullable();
            $table->char('country', 2)->nullable();
            $table->char('currency_preference', 3)->default('ETB');
            $table->foreignId('payment_term_id')->nullable()->constrained('payment_terms');
            $table->jsonb('custom_fields')->nullable();
            $table->timestampsTz();
        });

        // 5.2 purchase_orders
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('cascade');
            $table->string('po_number', 50)->unique();
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->date('order_date');
            $table->date('expected_delivery')->nullable();
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6);
            $table->string('status', 20); // draft, sent, partially_received, received, cancelled
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->constrained('users');
            $table->timestampsTz();
            $table->index('branch_id');
            $table->index('supplier_id');
            $table->index('order_date');
        });

        // 5.3 purchase_order_items (4NF Refactor)
        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products'); // POs are usually at product level
            $table->decimal('quantity', 12, 3);
            $table->foreignId('unit_id')->constrained('units');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('line_total', 15, 2);
            $table->decimal('received_quantity', 12, 3)->default(0);
            $table->timestampsTz();
            $table->index(['purchase_order_id', 'product_id']);
        });

        // 5.4 goods_receipts
        Schema::create('goods_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('cascade');
            $table->string('receipt_number', 50)->unique();
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders');
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->date('receipt_date');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestampTz('created_at')->useCurrent();
            $table->index('branch_id');
            $table->index('purchase_order_id');
        });

        // 5.5 goods_receipt_items (4NF Refactor)
        Schema::create('goods_receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receipt_id')->constrained('goods_receipts')->onDelete('cascade');
            $table->foreignId('purchase_order_item_id')->nullable()->constrained('purchase_order_items');
            $table->string('item_type'); // Product or Batch
            $table->unsignedBigInteger('item_id');
            $table->decimal('quantity_received', 12, 3);
            $table->foreignId('unit_id')->constrained('units');
            $table->decimal('cost_per_unit', 15, 2);
            $table->timestampsTz();
            $table->index(['item_id', 'item_type']);
        });

        // 5.6 supplier_invoices
        Schema::create('supplier_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders');
            $table->date('issue_date');
            $table->date('due_date');
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6);
            $table->decimal('subtotal', 15, 2)->nullable();
            $table->decimal('tax_total', 15, 2)->nullable();
            $table->decimal('grand_total', 15, 2);
            $table->string('status', 20); // draft, unpaid, partially_paid, paid, cancelled
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestampsTz();
            $table->index('supplier_id');
            $table->index('purchase_order_id');
        });

        // 5.7 supplier_invoice_items
        Schema::create('supplier_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_invoice_id')->constrained('supplier_invoices')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId('batch_id')->nullable()->constrained('batches');
            $table->decimal('quantity', 12, 3);
            $table->foreignId('unit_id')->constrained('units');
            $table->decimal('unit_price', 15, 2)->nullable();
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('line_total', 15, 2)->nullable();
            $table->foreignId('goods_receipt_item_id')->nullable()->constrained('goods_receipt_items');
            $table->timestampsTz();
        });

        // 5.8 supplier_payments
        Schema::create('supplier_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_invoice_id')->constrained('supplier_invoices');
            $table->decimal('amount', 15, 2);
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6);
            $table->date('payment_date');
            $table->foreignId('payment_method_id')->constrained('payment_methods');
            $table->string('reference_number', 255)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestampTz('created_at')->useCurrent();
            $table->index('supplier_invoice_id');
        });

        // 5.9 supplier_credit_notes
        Schema::create('supplier_credit_notes', function (Blueprint $table) {
            $table->id();
            $table->string('credit_note_number', 50)->unique();
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->foreignId('supplier_invoice_id')->nullable()->constrained('supplier_invoices');
            $table->date('issue_date');
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6)->nullable();
            $table->decimal('total_amount', 15, 2);
            $table->text('reason')->nullable();
            $table->string('status', 20); // draft, issued, applied
            $table->foreignId('created_by')->constrained('users');
            $table->timestampsTz();
        });

        // 5.10 supplier_credit_note_items
        Schema::create('supplier_credit_note_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credit_note_id')->constrained('supplier_credit_notes')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->decimal('quantity', 12, 3)->nullable();
            $table->decimal('unit_price', 15, 2)->nullable();
            $table->decimal('line_total', 15, 2)->nullable();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_credit_note_items');
        Schema::dropIfExists('supplier_credit_notes');
        Schema::dropIfExists('supplier_payments');
        Schema::dropIfExists('supplier_invoice_items');
        Schema::dropIfExists('supplier_invoices');
        Schema::dropIfExists('goods_receipt_items');
        Schema::dropIfExists('goods_receipts');
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('suppliers');
    }
};
