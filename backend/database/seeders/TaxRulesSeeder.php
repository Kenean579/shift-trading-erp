<?php

namespace Database\Seeders;

use App\Models\TaxRule;
use Illuminate\Database\Seeder;

class TaxRulesSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            [
                'name' => 'VAT on Local Sales',
                'description' => '15% VAT for domestic sales',
                'priority' => 1,
                'is_active' => true,
                'conditions' => ['customer_country' => 'ET', 'min_amount' => 0],
                'tax_type' => 'percentage',
                'tax_rate' => 15.0000,
                'applies_to' => 'line_item',
                'effective_from' => '2025-01-01',
                'effective_to' => null,
            ],
            [
                'name' => 'Export - Zero rated',
                'description' => 'No VAT on exports',
                'priority' => 2,
                'is_active' => true,
                'conditions' => ['customer_country' => ['KE', 'AE', 'SO'], 'min_amount' => 0],
                'tax_type' => 'percentage',
                'tax_rate' => 0.0000,
                'applies_to' => 'line_item',
                'effective_from' => '2025-01-01',
                'effective_to' => null,
            ],
        ];

        foreach ($rules as $rule) {
            TaxRule::updateOrCreate(['name' => $rule['name']], $rule);
        }
    }
}
