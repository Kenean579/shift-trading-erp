<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Owner (Admin)
        $shiferaw = User::firstOrCreate(
            ['email' => 'shiferaw@shifttrading.com'],
            [
                'name' => 'Shiferaw Berhanu Adema',
                'password' => Hash::make('password'),
                'is_employee' => true,
                'employee_details' => json_encode(['position' => 'Owner & General Manager', 'phone' => '+251-91-123-4567']),
                'is_active' => true,
            ]
        );
        if (! $shiferaw->hasRole('Admin')) {
            $shiferaw->assignRole('Admin');
        }

        // Assistant Manager
        $enyew = User::firstOrCreate(
            ['email' => 'enyew@shifttrading.com'],
            [
                'name' => 'Enyew Melese Haile',
                'password' => Hash::make('password'),
                'is_employee' => true,
                'employee_details' => json_encode(['position' => 'Assistant Manager', 'phone' => '+251-92-234-5678']),
                'is_active' => true,
            ]
        );
        if (! $enyew->hasRole('Admin')) {
            $enyew->assignRole('Admin');
        }

        // Accountant
        $hanna = User::firstOrCreate(
            ['email' => 'hanna@shifttrading.com'],
            [
                'name' => 'Hanna Mekonnen',
                'password' => Hash::make('password'),
                'is_employee' => true,
                'employee_details' => json_encode(['position' => 'Chief Accountant', 'phone' => '+251-93-345-6789']),
                'is_active' => true,
            ]
        );
        if (! $hanna->hasRole('Accountant')) {
            $hanna->assignRole('Accountant');
        }

        // Warehouse Manager
        $bekele = User::firstOrCreate(
            ['email' => 'bekele@shifttrading.com'],
            [
                'name' => 'Bekele Tadesse',
                'password' => Hash::make('password'),
                'is_employee' => true,
                'employee_details' => json_encode(['position' => 'Warehouse Manager', 'phone' => '+251-94-456-7890']),
                'is_active' => true,
            ]
        );
        if (! $bekele->hasRole('Warehouse Manager')) {
            $bekele->assignRole('Warehouse Manager');
        }
    }
}
