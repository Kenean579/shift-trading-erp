<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrenciesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('currencies')->upsert([
            ['code' => 'ETB', 'name' => 'Ethiopian Birr',  'symbol' => 'Br',  'is_base' => true],
            ['code' => 'USD', 'name' => 'US Dollar',       'symbol' => '$',   'is_base' => false],
            ['code' => 'EUR', 'name' => 'Euro',            'symbol' => '€',   'is_base' => false],
            ['code' => 'KES', 'name' => 'Kenyan Shilling', 'symbol' => 'KSh', 'is_base' => false],
            ['code' => 'AED', 'name' => 'UAE Dirham',      'symbol' => 'د.إ',  'is_base' => false],
        ], ['code'], ['name', 'symbol', 'is_base']);
    }
}
