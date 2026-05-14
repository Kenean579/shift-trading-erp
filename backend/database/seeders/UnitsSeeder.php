<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('units')->upsert([
            ['name' => 'Kilogram',  'symbol' => 'kg',         'dimension' => 'weight', 'is_base' => true],
            ['name' => 'Metric Ton', 'symbol' => 'MT',        'dimension' => 'weight', 'is_base' => false],
            ['name' => '50kg Bag',  'symbol' => 'bag(50kg)', 'dimension' => 'weight', 'is_base' => false],
            ['name' => 'Container', 'symbol' => 'container', 'dimension' => 'volume', 'is_base' => false],
            ['name' => 'Bulk',      'symbol' => 'bulk',      'dimension' => 'weight', 'is_base' => false],
        ], ['name'], ['symbol', 'dimension', 'is_base']);
    }
}
