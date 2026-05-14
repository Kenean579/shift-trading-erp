<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\EmployeePayment;
use App\Models\PaymentMethod;
use App\Models\PurchaseOrder;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmployeePaymentsSeeder extends Seeder
{
    public function run(): void
    {
        $abebe = Employee::where('name', 'Abebe Tadesse')->first();
        $dawit = Employee::where('name', 'Dawit Alemu')->first();
        $chala = Employee::where('name', 'Chala Dibaba')->first();
        $mulugeta = Employee::where('name', 'Mulugeta Girma')->first();

        $bankTransfer = PaymentMethod::where('name', 'Bank Transfer')->first();
        $cash = PaymentMethod::where('name', 'Cash')->first();
        $mobileMoney = PaymentMethod::where('name', 'Mobile Money')->first();
        
        $admin = User::first();

        if (!$abebe || !$dawit || !$chala || !$mulugeta || !$bankTransfer || !$cash || !$mobileMoney) return;

        // Payment 1: Abebe Tadesse - 4500 ETB (Bank Transfer)
        EmployeePayment::create([
            'employee_id' => $abebe->id,
            'amount' => 4500,
            'payment_date' => '2025-01-31',
            'work_description' => 'የጥበቃ ደመወዝ - ጥር 2017',
            'payment_method_id' => $bankTransfer->id,
            'created_by' => $admin->id,
        ]);

        // Payment 2: Dawit Alemu - 400 ETB x 20 days = 8000 ETB (Cash)
        EmployeePayment::create([
            'employee_id' => $dawit->id,
            'amount' => 8000,
            'payment_date' => '2025-01-31',
            'days_worked' => 20,
            'work_description' => 'የመጋዘን ስራ - ጥር 2017',
            'payment_method_id' => $cash->id,
            'created_by' => $admin->id,
        ]);

        // Payment 3: Chala Dibaba - 300 ETB x 15 days = 4500 ETB (Mobile Money)
        EmployeePayment::create([
            'employee_id' => $chala->id,
            'amount' => 4500,
            'payment_date' => '2025-01-15',
            'days_worked' => 15,
            'work_description' => 'ቀይ ቦሎቄ መጫን ከዳጉርሳ',
            'payment_method_id' => $mobileMoney->id,
            'created_by' => $admin->id,
        ]);

        // Payment 4: Mulugeta Girma - 400 ETB x 25 days = 10000 ETB (Bank Transfer)
        EmployeePayment::create([
            'employee_id' => $mulugeta->id,
            'amount' => 10000,
            'payment_date' => '2025-01-31',
            'days_worked' => 25,
            'work_description' => 'የመጋዘን ስራ እና ማቆርቆር - ጥር 2017',
            'payment_method_id' => $bankTransfer->id,
            'created_by' => $admin->id,
        ]);
    }
}
