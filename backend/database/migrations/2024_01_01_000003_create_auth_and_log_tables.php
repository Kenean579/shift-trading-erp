<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        // 3.1 contacts (Polymorphic for 4NF)
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('contactable_type');
            $table->unsignedBigInteger('contactable_id');
            $table->string('label', 100); // e.g. 'Main Office', 'Emergency', 'Warehouse'
            $table->string('type', 20); // phone, email, whatsapp, telegram
            $table->string('value', 255);
            $table->boolean('is_primary')->default(false);
            $table->timestampsTz();
            $table->index(['contactable_type', 'contactable_id']);
        });

        // 3.2 roles (Spatie compatible)
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 166); // max length for index
            $table->string('guard_name', 166);
            $table->text('description')->nullable(); // custom addition
            $table->timestamps();
            $table->unique(['name', 'guard_name']);
        });

        // 3.3 permissions (Spatie compatible)
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 166);
            $table->string('guard_name', 166);
            $table->timestamps();
            $table->unique(['name', 'guard_name']);
        });

        // 3.4 model_has_permissions (Spatie compatible)
        Schema::create('model_has_permissions', function (Blueprint $table) {
            $table->foreignId('permission_id')->constrained('permissions')->onDelete('cascade');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->index(['model_id', 'model_type'], 'model_has_permissions_model_id_model_type_index');
            $table->primary(['permission_id', 'model_id', 'model_type'], 'model_has_permissions_permission_model_type_primary');
        });

        // 3.5 model_has_roles (Spatie compatible)
        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->index(['model_id', 'model_type'], 'model_has_roles_model_id_model_type_index');
            $table->primary(['role_id', 'model_id', 'model_type'], 'model_has_roles_role_model_type_primary');
        });

        // 3.6 role_has_permissions (Spatie compatible)
        Schema::create('role_has_permissions', function (Blueprint $table) {
            $table->foreignId('permission_id')->constrained('permissions')->onDelete('cascade');
            $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
            $table->primary(['permission_id', 'role_id']);
        });

        // Re-calculate indices for Spatie cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 3.6 activity_log
        Schema::create('activity_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('action', 100);
            $table->string('entity_type', 100)->nullable();
            $table->bigInteger('entity_id')->nullable();
            $table->jsonb('old_values')->nullable();
            $table->jsonb('new_values')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->index('user_id');
            $table->index('created_at');
        });

        // 3.7 notifications
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('type', 50);
            $table->string('title', 255);
            $table->text('body');
            $table->jsonb('data')->nullable();
            $table->timestampTz('read_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('activity_log');
        Schema::dropIfExists('role_has_permissions');
        Schema::dropIfExists('model_has_roles');
        Schema::dropIfExists('model_has_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
