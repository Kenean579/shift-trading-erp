<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WarehousesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('warehouses')->upsert([
            ['name' => 'Main Silo – Addis',   'location' => 'Addis Ababa', 'is_active' => true],
            ['name' => 'Transit Warehouse',   'location' => 'Mojo',        'is_active' => true],
            ['name' => 'Port Shed – Djibouti', 'location' => 'Djibouti',    'is_active' => true],
        ], ['name'], ['location', 'is_active']);
    }
}
