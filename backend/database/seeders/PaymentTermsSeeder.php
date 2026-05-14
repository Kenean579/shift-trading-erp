<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentTermsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('payment_terms')->upsert([
            ['name' => 'Net 30',           'days_due' => 30],
            ['name' => 'Net 60',           'days_due' => 60],
            ['name' => 'Advance Payment',  'days_due' => 0],
            ['name' => 'Cash on Delivery', 'days_due' => 0],
            ['name' => 'Net 15',           'days_due' => 15],
        ], ['name'], ['days_due']);
    }
}
