<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeesSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            // Permanent
            [
                'name' => 'Abebe Tadesse',
                'phone' => '+251-91-000-0001',
                'employee_type' => 'permanent',
                'position' => 'Security Guard',
                'monthly_salary' => 4500,
                'join_date' => '2024-01-15',
            ],
            [
                'name' => 'Almaz Haile',
                'phone' => '+251-91-000-0002',
                'employee_type' => 'permanent',
                'position' => 'Cleaner',
                'monthly_salary' => 3500,
                'join_date' => '2024-03-01',
            ],
            // Temporary
            [
                'name' => 'Dawit Alemu',
                'phone' => '+251-91-000-0004',
                'employee_type' => 'temporary',
                'position' => 'Warehouse Worker',
                'daily_rate' => 400,
                'join_date' => '2024-06-01',
            ],
            [
                'name' => 'Tesfaye Bekele',
                'phone' => '+251-91-000-0005',
                'employee_type' => 'temporary',
                'position' => 'Grain Sorter',
                'daily_rate' => 350,
                'join_date' => '2024-07-15',
            ],
            [
                'name' => 'Mulugeta Girma',
                'phone' => '+251-91-000-0006',
                'employee_type' => 'temporary',
                'position' => 'Warehouse Worker',
                'daily_rate' => 400,
                'join_date' => '2024-08-01',
            ],
            // Daily
            [
                'name' => 'Chala Dibaba',
                'phone' => '+251-91-000-0003',
                'employee_type' => 'daily',
                'position' => 'Loader',
                'daily_rate' => 300,
                'join_date' => '2024-06-01',
            ],
            [
                'name' => 'Tamiru Keno',
                'phone' => '+251-91-000-0007',
                'employee_type' => 'daily',
                'position' => 'Loader',
                'daily_rate' => 300,
                'join_date' => '2024-06-01',
            ],
            [
                'name' => 'Girma Tola',
                'phone' => '+251-91-000-0008',
                'employee_type' => 'daily',
                'position' => 'Cleaner/Bagger',
                'daily_rate' => 250,
                'join_date' => '2024-06-01',
            ],
            [
                'name' => 'Bizuayehu Fikre',
                'phone' => '+251-91-000-0009',
                'employee_type' => 'daily',
                'position' => 'Cleaner/Bagger',
                'daily_rate' => 250,
                'join_date' => '2024-06-01',
            ],
            [
                'name' => 'Yonas Mamo',
                'phone' => '+251-91-000-0010',
                'employee_type' => 'daily',
                'position' => 'Heavy Loader',
                'daily_rate' => 350,
                'join_date' => '2024-06-01',
            ],
        ];

        foreach ($employees as $e) {
            Employee::firstOrCreate(['name' => $e['name']], $e);
        }
    }
}
