<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchesSeeder extends Seeder
{
    public function run(): void
    {
        Branch::firstOrCreate(
            ['code' => 'MAIN-HQ'],
            [
                'name' => 'SHIFT Trading HQ - Addis Ababa',
                'address' => 'Bole Road, Addis Ababa, Ethiopia',
                'phone' => '+251-11-123-4567',
                'email' => 'hq@shifttrading.com',
                'is_active' => true,
            ]
        );
    }
}
