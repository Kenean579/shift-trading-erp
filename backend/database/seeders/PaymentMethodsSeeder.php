<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentMethodsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('payment_methods')->upsert([
            ['name' => 'Cash',                'is_active' => true],
            ['name' => 'Bank Transfer',       'is_active' => true],
            ['name' => 'Cheque',              'is_active' => true],
            ['name' => 'Mobile Money',        'is_active' => true],
            ['name' => 'Letter of Credit',    'is_active' => true],
        ], ['name'], ['is_active']);
    }
}
