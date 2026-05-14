<?php

namespace Database\Seeders;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Database\Seeder;

class FoldersSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        $contracts = Folder::firstOrCreate(['name' => 'Contracts'], ['created_by' => $admin->id]);
        Folder::firstOrCreate(['name' => 'Export', 'parent_id' => $contracts->id], ['created_by' => $admin->id]);
        Folder::firstOrCreate(['name' => 'Local', 'parent_id' => $contracts->id], ['created_by' => $admin->id]);

        $tax = Folder::firstOrCreate(['name' => 'Tax Documents'], ['created_by' => $admin->id]);
        Folder::firstOrCreate(['name' => '2024', 'parent_id' => $tax->id], ['created_by' => $admin->id]);
        Folder::firstOrCreate(['name' => '2025', 'parent_id' => $tax->id], ['created_by' => $admin->id]);

        Folder::firstOrCreate(['name' => 'Shipping Docs'], ['created_by' => $admin->id]);
        Folder::firstOrCreate(['name' => 'Invoices'], ['created_by' => $admin->id]);
    }
}
