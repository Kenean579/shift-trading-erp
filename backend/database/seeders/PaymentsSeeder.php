<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Database\Seeder;

class PaymentsSeeder extends Seeder
{
    public function run(): void
    {
        $inv1 = Invoice::where('invoice_number', 'INV-2025-001')->first();
        $inv2 = Invoice::where('invoice_number', 'INV-2025-002')->first();
        $inv3 = Invoice::where('invoice_number', 'INV-2025-003')->first();
        $inv4 = Invoice::where('invoice_number', 'INV-2025-004')->first();

        $bankTransfer = PaymentMethod::where('name', 'Bank Transfer')->first();
        $lc = PaymentMethod::where('name', 'Letter of Credit')->first();
        $mobileMoney = PaymentMethod::where('name', 'Mobile Money')->first();
        
        $admin = User::first();

        if (!$inv1 || !$inv2 || !$inv3 || !$inv4 || !$bankTransfer || !$lc || !$mobileMoney) return;

        // Payment 1: INV-2025-001 -> Bank Transfer -> 10000 USD
        Payment::create([
            'invoice_id' => $inv1->id,
            'amount' => 10000,
            'currency' => 'USD',
            'exchange_rate_to_base' => $inv1->exchange_rate_to_base,
            'payment_date' => '2025-01-22',
            'payment_method_id' => $bankTransfer->id,
            'reference_number' => 'BT-1001',
            'notes' => 'ጆን ሙሉ ክፍያ - Bank Transfer',
            'created_by' => $admin->id,
        ]);

        // Payment 2: INV-2025-002 -> Letter of Credit -> 7000 USD
        Payment::create([
            'invoice_id' => $inv2->id,
            'amount' => 7000,
            'currency' => 'USD',
            'exchange_rate_to_base' => $inv2->exchange_rate_to_base,
            'payment_date' => '2025-01-26',
            'payment_method_id' => $lc->id,
            'reference_number' => 'LC-88339',
            'notes' => 'ጆን - LC Payment',
            'created_by' => $admin->id,
        ]);

        // Payment 3: INV-2025-003 -> Bank Transfer -> 1500 USD (Partial)
        Payment::create([
            'invoice_id' => $inv3->id,
            'amount' => 1500,
            'currency' => 'USD',
            'exchange_rate_to_base' => $inv3->exchange_rate_to_base,
            'payment_date' => '2025-02-15',
            'payment_method_id' => $bankTransfer->id,
            'reference_number' => 'BT-NBO-445',
            'notes' => 'የኬንያ ከፊል ክፍያ',
            'created_by' => $admin->id,
        ]);

        // Payment 4: INV-2025-004 -> Telebirr -> 333500 ETB
        Payment::create([
            'invoice_id' => $inv4->id,
            'amount' => 333500,
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'payment_date' => '2025-02-12',
            'payment_method_id' => $mobileMoney->id,
            'reference_number' => 'TB-998877',
            'notes' => 'በቴሌብር የተከፈለ - መርካቶ',
            'created_by' => $admin->id,
        ]);
    }
}
