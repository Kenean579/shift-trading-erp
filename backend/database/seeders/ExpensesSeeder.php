<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Expense;
use App\Models\PurchaseOrder;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExpensesSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::where('code', 'MAIN-HQ')->first();
        $admin = User::first();
        
        $transport = Category::where('slug', 'transport')->first();
        $labor = Category::where('slug', 'labor')->first();
        $bagging = Category::where('slug', 'bagging')->first();
        $warehouseRent = Category::where('slug', 'warehouse-rent')->first();

        $po1 = PurchaseOrder::where('po_number', 'PO-2025-001')->first();
        $po2 = PurchaseOrder::where('po_number', 'PO-2025-002')->first();
        $po3 = PurchaseOrder::where('po_number', 'PO-2025-003')->first();
        $po4 = PurchaseOrder::where('po_number', 'PO-2025-004')->first();
        $po5 = PurchaseOrder::where('po_number', 'PO-2025-005')->first();

        if (!$branch || !$transport || !$labor || !$bagging || !$warehouseRent) return;

        // EXPENSE 1: Transport for PO-2025-001
        Expense::create([
            'branch_id' => $branch->id,
            'description' => 'ትራንስፖርት ከዳጉርሳ አዲስ አበባ - ቀይ ቦሎቄ',
            'amount' => 15000,
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'expense_date' => '2025-01-10',
            'category_id' => $transport->id,
            'linked_transaction_type' => 'App\\Models\\PurchaseOrder',
            'linked_transaction_id' => $po1 ? $po1->id : null,
            'created_by' => $admin->id,
        ]);

        // EXPENSE 2: Loading/Unloading for PO-2025-001
        Expense::create([
            'branch_id' => $branch->id,
            'description' => 'መጫኛ ማውረጃ - ቀይ ቦሎቄ 50 ኩንታል',
            'amount' => 5000,
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'expense_date' => '2025-01-10',
            'category_id' => $labor->id,
            'linked_transaction_type' => 'App\\Models\\PurchaseOrder',
            'linked_transaction_id' => $po1 ? $po1->id : null,
            'created_by' => $admin->id,
        ]);

        // EXPENSE 3: Transport for PO-2025-002
        Expense::create([
            'branch_id' => $branch->id,
            'description' => 'ትራንስፖርት ዳጉርሳ-አዲስ - ነጭ ቦሎቄ እና አተር',
            'amount' => 12000,
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'expense_date' => '2025-01-15',
            'category_id' => $transport->id,
            'linked_transaction_type' => 'App\\Models\\PurchaseOrder',
            'linked_transaction_id' => $po2 ? $po2->id : null,
            'created_by' => $admin->id,
        ]);

        // EXPENSE 4: Bagging for PO-2025-003
        Expense::create([
            'branch_id' => $branch->id,
            'description' => 'ማቆርቆሪያ ለበቆሎ - 200 ቦርሳ',
            'amount' => 6000,
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'expense_date' => '2025-02-01',
            'category_id' => $bagging->id,
            'linked_transaction_type' => 'App\\Models\\PurchaseOrder',
            'linked_transaction_id' => $po3 ? $po3->id : null,
            'created_by' => $admin->id,
        ]);

        // EXPENSE 5: Transport for PO-2025-003
        Expense::create([
            'branch_id' => $branch->id,
            'description' => 'ትራንስፖርት በቆሎ ከባሌ-አዲስ አበባ',
            'amount' => 25000,
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'expense_date' => '2025-02-01',
            'category_id' => $transport->id,
            'linked_transaction_type' => 'App\\Models\\PurchaseOrder',
            'linked_transaction_id' => $po3 ? $po3->id : null,
            'created_by' => $admin->id,
        ]);

        // EXPENSE 6: Transport for PO-2025-004
        Expense::create([
            'branch_id' => $branch->id,
            'description' => 'ትራንስፖርት ጤፍ ከጎጃም',
            'amount' => 8000,
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'expense_date' => '2025-02-10',
            'category_id' => $transport->id,
            'linked_transaction_type' => 'App\\Models\\PurchaseOrder',
            'linked_transaction_id' => $po4 ? $po4->id : null,
            'created_by' => $admin->id,
        ]);

        // EXPENSE 7: Transport for PO-2025-005
        Expense::create([
            'branch_id' => $branch->id,
            'description' => 'ትራንስፖርት ስንዴ ከአርሲ-አዲስ',
            'amount' => 20000,
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'expense_date' => '2025-02-20',
            'category_id' => $transport->id,
            'linked_transaction_type' => 'App\\Models\\PurchaseOrder',
            'linked_transaction_id' => $po5 ? $po5->id : null,
            'created_by' => $admin->id,
        ]);

        // EXPENSE 8: Warehouse rent
        Expense::create([
            'branch_id' => $branch->id,
            'description' => 'የመጋዘን ኪራይ - የካቲት 2017',
            'amount' => 30000,
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'expense_date' => '2025-02-01',
            'category_id' => $warehouseRent->id,
            'linked_transaction_type' => null,
            'linked_transaction_id' => null,
            'created_by' => $admin->id,
        ]);
    }
}
