<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\PriceList;
use App\Models\Product;
use Illuminate\Database\Seeder;

class PriceListsSeeder extends Seeder
{
    public function run(): void
    {
        $teff = Product::where('sku', 'TEF-001-WH')->first();
        $maize = Product::where('sku', 'MAI-001-SD')->first();
        $wheat = Product::where('sku', 'WHT-001')->first();

        $nairobi = Customer::where('company_name', 'like', '%Nairobi%')->first();
        $djibouti = Customer::where('company_name', 'like', '%Djibouti%')->first();

        if (!$teff || !$maize || !$wheat || !$nairobi || !$djibouti) return;

        // Export price list (USD)
        $exportPL = PriceList::firstOrCreate(['name' => 'General Export Prices'],
            ['type' => 'export', 'is_active' => true]
        );
        $exportPL->items()->syncWithoutDetaching([
            $teff->id => ['unit_price' => 1200, 'currency' => 'USD'],
            $maize->id => ['unit_price' => 350,  'currency' => 'USD'],
            $wheat->id => ['unit_price' => 420,  'currency' => 'USD'],
        ]);

        // Kenya specific
        $kenyaPL = PriceList::firstOrCreate(['name' => 'Kenya Special Rates'],
            ['type' => 'customer', 'is_active' => true]
        );
        $kenyaPL->items()->syncWithoutDetaching([
            $teff->id => ['unit_price' => 1150, 'currency' => 'USD'],
            $maize->id => ['unit_price' => 340, 'currency' => 'USD'],
        ]);
        $nairobi->priceLists()->syncWithoutDetaching([$kenyaPL->id]);

        // Djibouti Contract
        $djiboutiPL = PriceList::firstOrCreate(['name' => 'Djibouti Contract Prices'],
            ['type' => 'customer', 'is_active' => true]
        );
        $djiboutiPL->items()->syncWithoutDetaching([
            $wheat->id => ['unit_price' => 410, 'currency' => 'USD'],
            $teff->id => ['unit_price' => 1180, 'currency' => 'USD'],
        ]);
        $djibouti->priceLists()->syncWithoutDetaching([$djiboutiPL->id]);
    }
}
