<?php

namespace App\Jobs;

use App\Models\File;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessDocumentOCR implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $fileId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $fileId)
    {
        $this->fileId = $fileId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $file = File::find($this->fileId);

        if (! $file) {
            return;
        }

        try {
            // Mock OCR Processing
            // In a real application, you would use an OCR service like AWS Textract, Google Cloud Vision, or Tesseract.
            Log::info("Processing OCR for file ID: {$this->fileId}");

            // Simulating OCR delay
            sleep(2);

            $file->ocr_text = 'Extracted text content from document (Simulated OCR) '.now()->toDateTimeString();
            $file->save();

            Log::info("OCR Processing completed for file ID: {$this->fileId}");
        } catch (\Exception $e) {
            Log::error("OCR Processing failed for file ID: {$this->fileId}. Error: ".$e->getMessage());
            // Depending on requirements, we might let the job fail so it retries,
            // or just log it if we don't want to retry OCR.
            throw $e;
        }
    }
}
