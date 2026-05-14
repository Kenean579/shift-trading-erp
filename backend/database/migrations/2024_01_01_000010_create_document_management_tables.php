<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 14.1 folders
        Schema::create('folders', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->foreignId('parent_id')->nullable()->constrained('folders')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users');
            $table->timestampsTz();
        });

        // 14.2 files
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string('original_name', 255);
            $table->string('stored_path', 500);
            $table->string('mime_type', 100)->nullable();
            $table->bigInteger('size')->nullable();
            $table->foreignId('folder_id')->nullable()->constrained('folders')->onDelete('set null');
            $table->foreignId('user_id')->constrained('users');
            $table->text('ocr_text')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->index('folder_id');
            $table->index('created_at');
        });

        // 14.3 tags
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestampsTz();
        });

        // 14.4 file_tags
        Schema::create('file_tags', function (Blueprint $table) {
            $table->foreignId('file_id')->constrained('files')->onDelete('cascade');
            $table->foreignId('tag_id')->constrained('tags')->onDelete('cascade');
            $table->primary(['file_id', 'tag_id']);
        });

        // 14.5 transaction_documents
        Schema::create('transaction_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('file_id')->constrained('files')->onDelete('cascade');
            $table->string('transaction_type', 100);
            $table->bigInteger('transaction_id');
            $table->string('link_description', 255)->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['transaction_type', 'transaction_id']);
        });

        // Update expenses table to add foreign key for receipt_file_id
        Schema::table('expenses', function (Blueprint $table) {
            $table->foreign('receipt_file_id')->references('id')->on('files')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropForeign(['receipt_file_id']);
        });
        Schema::dropIfExists('transaction_documents');
        Schema::dropIfExists('file_tags');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('files');
        Schema::dropIfExists('folders');
    }
};
