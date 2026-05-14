<?php

namespace Tests\Feature;

use App\Models\File;
use App\Models\Invoice;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentTest extends TestCase
{
    public function test_can_upload_file_and_link_to_transaction()
    {
        Storage::fake('public');
        $admin = $this->actingAsAdmin();

        $file = UploadedFile::fake()->create('invoice.pdf', 100);
        $response = $this->postJson('/api/files/upload', [
            'file' => $file,
            'folder_id' => null,
        ]);

        $response->assertStatus(201);
        $fileId = $response->json('data.id');

        // Link to a transaction
        $invoice = Invoice::factory()->create(['created_by' => $admin->id, 'updated_by' => $admin->id]);
        $linkResponse = $this->postJson("/api/files/{$fileId}/link", [
            'transaction_type' => 'invoice',
            'transaction_id' => $invoice->id,
            'link_description' => 'Test link',
        ]);

        $linkResponse->assertStatus(200);
        $this->assertDatabaseHas('transaction_documents', [
            'file_id' => $fileId,
            'transaction_type' => 'invoice',
            'transaction_id' => $invoice->id,
        ]);
    }

    public function test_can_search_files()
    {
        Storage::fake('public');
        $admin = $this->actingAsAdmin();
        $file = File::factory()->create([
            'original_name' => 'customs-declaration.pdf',
            'user_id' => $admin->id,
        ]);
        $response = $this->getJson('/api/files/search?query=customs');
        $response->assertStatus(200)
            ->assertJsonFragment(['original_name' => 'customs-declaration.pdf']);
    }
}
