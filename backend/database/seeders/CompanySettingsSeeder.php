<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySettingsSeeder extends Seeder
{
    public function run(): void
    {
        $baseCurrency = DB::table('currencies')->where('code', 'ETB')->first();

        DB::table('company_settings')->updateOrInsert(
            ['id' => 1],
            [
                'company_name' => 'SHIFT Trading PLC – Cereal Exporters',
                'trade_name' => 'SHIFT Trading',
                'tax_id' => 'ET123456789',
                'address' => 'Bole Road, Addis Ababa, Ethiopia',
                'phone' => '+251 11 123 4567',
                'email' => 'info@shifttrading.com',
                'base_currency_id' => $baseCurrency->id,
                'default_language' => 'en',
                'date_format' => 'Y-m-d',
                'timezone' => 'Africa/Addis_Ababa',
            ]
        );
    }
}
