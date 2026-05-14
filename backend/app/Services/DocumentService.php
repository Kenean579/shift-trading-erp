<?php

namespace App\Services;

use App\Jobs\ProcessDocumentOCR;
use App\Models\File;
use App\Models\TransactionDocument;
use Illuminate\Http\UploadedFile;

class DocumentService
{
    /**
     * Upload a file and store its record in the database.
     */
    public function uploadFile(UploadedFile $uploadedFile, int $userId, ?int $folderId = null): File
    {
        $path = $uploadedFile->store('documents', 'local'); // or 's3'

        $file = File::create([
            'original_name' => $uploadedFile->getClientOriginalName(),
            'stored_path' => $path,
            'mime_type' => $uploadedFile->getMimeType(),
            'size' => $uploadedFile->getSize(),
            'folder_id' => $folderId,
            'user_id' => $userId,
            'created_at' => now(),
        ]);

        // Optionally dispatch OCR job if it's an image or PDF
        if (in_array($file->mime_type, ['application/pdf', 'image/jpeg', 'image/png'])) {
            ProcessDocumentOCR::dispatch($file->id);
        }

        return $file;
    }

    /**
     * Link a file to a specific transaction.
     */
    public function linkToTransaction(int $fileId, string $transactionType, int $transactionId, ?string $linkDescription = null): TransactionDocument
    {
        return TransactionDocument::create([
            'file_id' => $fileId,
            'transaction_type' => $transactionType,
            'transaction_id' => $transactionId,
            'link_description' => $linkDescription,
            'created_at' => now(),
        ]);
    }
}
