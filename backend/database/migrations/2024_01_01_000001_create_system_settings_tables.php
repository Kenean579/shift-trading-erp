<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1.2 currencies
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->char('code', 3)->unique();
            $table->string('name', 100);
            $table->string('symbol', 10)->nullable();
            $table->boolean('is_base')->default(false);
            $table->timestampsTz();
        });

        // 1.2 branches
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('code', 50)->unique();
            $table->text('address')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        // 1.1 company_settings
        Schema::create('company_settings', function (Blueprint $table) {
            $table->smallInteger('id')->primary(); // Will be set to 1
            $table->string('company_name', 255);
            $table->string('trade_name', 255)->nullable();
            $table->string('tax_id', 100)->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('logo_path', 500)->nullable();
            $table->foreignId('base_currency_id')->constrained('currencies');
            $table->string('default_language', 10)->default('en');
            $table->string('date_format', 20)->default('Y-m-d');
            $table->string('timezone', 50)->default('UTC');
            $table->timestampsTz();
        });

        // 1.3 exchange_rates
        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_currency_id')->constrained('currencies');
            $table->foreignId('to_currency_id')->constrained('currencies');
            $table->decimal('rate', 15, 6);
            $table->date('date');
            $table->string('source', 50)->nullable(); // 'manual', 'api'
            $table->unique(['from_currency_id', 'to_currency_id', 'date']);
            $table->timestampsTz();
        });

        // 1.4 payment_terms
        Schema::create('payment_terms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->integer('days_due');
            $table->text('description')->nullable();
            $table->timestampsTz();
        });

        // 1.5 payment_methods
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        // 1.6 sales_order_statuses
        Schema::create('sales_order_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->smallInteger('sort_order')->default(0);
            $table->boolean('is_default')->default(false);
            $table->string('color', 20)->nullable();
            $table->timestampsTz();
        });

        // 1.7 units
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->string('symbol', 20)->unique();
            $table->string('dimension', 50);
            $table->boolean('is_base')->default(false);
            $table->timestampsTz();
        });

        // 1.8 unit_conversions
        Schema::create('unit_conversions', function (Blueprint $table) {
            $table->foreignId('from_unit_id')->constrained('units')->onDelete('cascade');
            $table->foreignId('to_unit_id')->constrained('units')->onDelete('cascade');
            $table->decimal('factor', 15, 6);
            $table->primary(['from_unit_id', 'to_unit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_conversions');
        Schema::dropIfExists('units');
        Schema::dropIfExists('sales_order_statuses');
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('payment_terms');
        Schema::dropIfExists('exchange_rates');
        Schema::dropIfExists('company_settings');
        Schema::dropIfExists('currencies');
    }
};
