<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalesOrderStatusesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('sales_order_statuses')->upsert([
            ['name' => 'Quotation',      'sort_order' => 1,  'is_default' => true,  'color' => '#6c757d'],
            ['name' => 'Confirmed',      'sort_order' => 2,  'is_default' => false, 'color' => '#0d6efd'],
            ['name' => 'Shipped',        'sort_order' => 3,  'is_default' => false, 'color' => '#198754'],
            ['name' => 'Delivered',      'sort_order' => 4,  'is_default' => false, 'color' => '#28a745'],
            ['name' => 'Invoiced',       'sort_order' => 5,  'is_default' => false, 'color' => '#ffc107'],
            ['name' => 'Cancelled',      'sort_order' => 6,  'is_default' => false, 'color' => '#dc3545'],
        ], ['name'], ['sort_order', 'is_default', 'color']);
    }
}
