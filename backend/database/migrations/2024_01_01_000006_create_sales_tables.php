<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 6.1 customers
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 255);
            $table->string('contact_person', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('phone', 50)->nullable();
            $table->text('address')->nullable();
            $table->string('tax_id', 100)->unique()->nullable();
            $table->char('country', 2)->nullable();
            $table->char('currency_preference', 3)->default('USD');
            $table->decimal('credit_limit', 15, 2)->nullable();
            $table->foreignId('payment_term_id')->nullable()->constrained('payment_terms');
            $table->string('incoterm_preference', 100)->nullable();
            $table->jsonb('custom_fields')->nullable();
            $table->timestampsTz();
        });

        // 6.2 price_lists
        Schema::create('price_lists', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('type', 20); // customer, customer_group, export, seasonal
            $table->boolean('is_active')->default(true);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestampsTz();
        });

        // 6.3 price_list_items
        Schema::create('price_list_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('price_list_id')->constrained('price_lists')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->decimal('unit_price', 15, 2);
            $table->char('currency', 3);
            $table->timestampsTz();
            $table->unique(['price_list_id', 'product_id']);
        });

        // 6.4 customer_price_lists
        Schema::create('customer_price_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('price_list_id')->constrained('price_lists')->onDelete('cascade');
            $table->timestampsTz();
            $table->unique(['customer_id', 'price_list_id']);
        });

        // 6.5 sales_orders
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('cascade');
            $table->string('order_number', 50)->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('salesperson_id')->nullable()->constrained('users');
            $table->foreignId('status_id')->constrained('sales_order_statuses');
            $table->date('order_date');
            $table->char('currency', 3);
            $table->decimal('exchange_rate_to_base', 15, 6);
            $table->string('incoterm', 100)->nullable();
            $table->text('shipping_address')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->constrained('users');
            $table->timestampsTz();
            $table->index('branch_id');
            $table->index('customer_id');
            $table->index('order_date');
        });

        // 6.6 sales_order_items (4NF - Product/Batch polymorphic linkage)
        Schema::create('sales_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('sales_orders')->onDelete('cascade');
            $table->string('item_type'); // Product or Batch
            $table->unsignedBigInteger('item_id');
            $table->decimal('quantity', 12, 3);
            $table->foreignId('unit_id')->constrained('units');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('line_total', 15, 2);
            $table->text('description_override')->nullable();
            $table->timestampsTz();
            $table->index(['item_id', 'item_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_order_items');
        Schema::dropIfExists('sales_orders');
        Schema::dropIfExists('customer_price_lists');
        Schema::dropIfExists('price_list_items');
        Schema::dropIfExists('price_lists');
        Schema::dropIfExists('customers');
    }
};
