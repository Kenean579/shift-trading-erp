<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 2.1 categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('slug', 255)->unique();
            $table->string('type', 50); // product, expense, document, asset, supplier, customer
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        // 2.2 category_closure
        Schema::create('category_closure', function (Blueprint $table) {
            $table->foreignId('ancestor_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('descendant_id')->constrained('categories')->onDelete('cascade');
            $table->smallInteger('depth');
            $table->primary(['ancestor_id', 'descendant_id']);
            $table->index(['descendant_id', 'depth']);
        });

        // 2.3 attribute_definitions
        Schema::create('attribute_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->unique();
            $table->string('type', 50); // text, number, select, date, boolean
            $table->jsonb('options')->nullable();
            $table->boolean('is_required')->default(false);
            $table->smallInteger('sort_order')->default(0);
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attribute_definitions');
        Schema::dropIfExists('category_closure');
        Schema::dropIfExists('categories');
    }
};
