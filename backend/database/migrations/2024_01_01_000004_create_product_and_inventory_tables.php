<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 4.1 products
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('sku', 100)->unique();
            $table->text('description')->nullable();
            $table->foreignId('base_unit_id')->constrained('units');
            $table->string('image_path', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->constrained('users');
            $table->timestampsTz();
        });

        // 4.2 product_categories
        Schema::create('product_categories', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->primary(['product_id', 'category_id']);
        });

        // 4.3 product_attribute_values
        Schema::create('product_attribute_values', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('attribute_definition_id')->constrained('attribute_definitions')->onDelete('cascade');
            $table->text('value');
            $table->primary(['product_id', 'attribute_definition_id']);
        });

        // 4.4 warehouses
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('cascade');
            $table->string('name', 255);
            $table->text('location')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        // 4.5 batches
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products');
            $table->string('batch_number', 100)->unique();
            $table->date('production_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->jsonb('custom_attributes')->nullable();
            $table->timestampsTz();
            $table->index('product_id');
        });

        // 4.5.1 batch_attribute_values (Fully Dynamic)
        Schema::create('batch_attribute_values', function (Blueprint $table) {
            $table->foreignId('batch_id')->constrained('batches')->onDelete('cascade');
            $table->foreignId('attribute_definition_id')->constrained('attribute_definitions')->onDelete('cascade');
            $table->text('value');
            $table->primary(['batch_id', 'attribute_definition_id']);
        });

        // 4.6 stock_items (Refactored for 4NF - removing transitive product_id)
        Schema::create('stock_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->string('item_type'); // Product or Batch
            $table->unsignedBigInteger('item_id');
            $table->decimal('quantity', 12, 3);
            $table->timestampsTz();
            $table->index(['item_id', 'item_type']);
        });

        // 4.7 stock_movements (4NF Refactor)
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->string('item_type'); // Product or Batch
            $table->unsignedBigInteger('item_id');
            $table->decimal('quantity_change', 12, 3);
            $table->string('movement_type', 50); // purchase, sale, adjustment, transfer, return, write_off
            $table->string('reference_type', 100)->nullable();
            $table->bigInteger('reference_id')->nullable();
            $table->foreignId('unit_id')->constrained('units');
            $table->text('notes')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['item_id', 'item_type']);
            $table->index('warehouse_id');
            $table->index('created_at');
        });

        // 4.8 inventory_adjustments
        Schema::create('inventory_adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('adjustment_number', 50)->unique();
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->date('adjustment_date');
            $table->text('reason')->nullable();
            $table->string('status', 20); // draft, approved
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestampsTz();
        });

        // 4.9 inventory_adjustment_items (4NF Refactor)
        Schema::create('inventory_adjustment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adjustment_id')->constrained('inventory_adjustments')->onDelete('cascade');
            $table->string('item_type'); // Product or Batch
            $table->unsignedBigInteger('item_id');
            $table->decimal('quantity_change', 12, 3);
            $table->foreignId('unit_id')->constrained('units');
            $table->text('reason')->nullable();
            $table->timestampsTz();
            $table->index(['item_id', 'item_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_adjustment_items');
        Schema::dropIfExists('inventory_adjustments');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('stock_items');
        Schema::dropIfExists('batches');
        Schema::dropIfExists('warehouses');
        Schema::dropIfExists('product_attribute_values');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('products');
    }
};
