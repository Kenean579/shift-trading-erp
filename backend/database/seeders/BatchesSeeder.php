<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Product;
use Illuminate\Database\Seeder;

class BatchesSeeder extends Seeder
{
    public function run(): void
    {
        $teff = Product::where('sku', 'TEF-001-WH')->first();
        $maize = Product::where('sku', 'MAI-001-SD')->first();
        $wheat = Product::where('sku', 'WHT-001')->first();

        if ($teff) {
            Batch::firstOrCreate(
                ['batch_number' => 'TEF-2025-001'],
                [
                    'product_id' => $teff->id,
                    'production_date' => '2025-01-10',
                    'expiry_date' => '2026-01-10',
                    'custom_attributes' => ['certification' => 'Organic', 'origin' => 'Gojam', 'quality_grade' => 'A'],
                ]
            );
        }

        if ($maize) {
            Batch::firstOrCreate(
                ['batch_number' => 'MAI-2025-001'],
                [
                    'product_id' => $maize->id,
                    'production_date' => '2025-02-15',
                    'expiry_date' => '2026-02-15',
                    'custom_attributes' => ['origin' => 'Bale', 'quality_grade' => 'B'],
                ]
            );
        }

        if ($wheat) {
            Batch::firstOrCreate(
                ['batch_number' => 'WHT-2025-001'],
                [
                    'product_id' => $wheat->id,
                    'production_date' => '2025-03-01',
                    'expiry_date' => '2026-03-01',
                    'custom_attributes' => ['origin' => 'Arsi', 'quality_grade' => 'A'],
                ]
            );
        }
    }
}
