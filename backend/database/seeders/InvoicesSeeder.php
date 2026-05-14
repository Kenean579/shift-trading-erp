<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\SalesOrder;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class InvoicesSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::where('code', 'MAIN-HQ')->first();
        $admin = User::first();
        
        $so1 = SalesOrder::where('order_number', 'SO-2025-001')->first();
        $so2 = SalesOrder::where('order_number', 'SO-2025-002')->first();
        $so3 = SalesOrder::where('order_number', 'SO-2025-003')->first();
        $so4 = SalesOrder::where('order_number', 'SO-2025-004')->first();
        $so5 = SalesOrder::where('order_number', 'SO-2025-005')->first();
        $so7 = SalesOrder::where('order_number', 'SO-2025-007')->first();

        if (!$branch) return;

        $invoicesData = [
            [
                'order' => $so1,
                'invoice_number' => 'INV-2025-001',
                'issue_date' => '2025-01-20',
                'due_date' => '2025-02-19',
                'subtotal' => 10000,
                'tax_total' => 0,
                'grand_total' => 10000,
                'status' => 'paid',
                'notes' => 'የጆን ሂሳብ - ቀይ ቦሎቄ',
            ],
            [
                'order' => $so2,
                'invoice_number' => 'INV-2025-002',
                'issue_date' => '2025-01-25',
                'due_date' => '2025-02-24',
                'subtotal' => 7000,
                'tax_total' => 0,
                'grand_total' => 7000,
                'status' => 'paid',
                'notes' => 'የጆን ሂሳብ - ነጭ ቦሎቄ',
            ],
            [
                'order' => $so3,
                'invoice_number' => 'INV-2025-003',
                'issue_date' => '2025-02-05',
                'due_date' => '2025-03-07',
                'subtotal' => 2600,
                'tax_total' => 0,
                'grand_total' => 2600,
                'status' => 'partially_paid',
                'notes' => 'የኬንያ ደረሰኝ',
            ],
            [
                'order' => $so4,
                'invoice_number' => 'INV-2025-004',
                'issue_date' => '2025-02-10',
                'due_date' => '2025-03-12',
                'subtotal' => 290000,
                'tax_total' => 43500,
                'grand_total' => 333500,
                'status' => 'paid',
                'notes' => 'በቆሎ ለመርካቶ ነጋዴ',
            ],
            [
                'order' => $so5,
                'invoice_number' => 'INV-2025-005',
                'issue_date' => '2025-02-15',
                'due_date' => '2025-03-17',
                'subtotal' => 234000,
                'tax_total' => 35100,
                'grand_total' => 269100,
                'status' => 'unpaid',
                'notes' => 'ስንዴ ለአዲስ አበባ ገበያ',
            ],
            [
                'order' => $so7,
                'invoice_number' => 'INV-2025-006',
                'issue_date' => '2025-03-01',
                'due_date' => '2025-03-31',
                'subtotal' => 70000,
                'tax_total' => 10500,
                'grand_total' => 80500,
                'status' => 'unpaid',
                'notes' => 'ቀይ ጤፍ ለአካፋ',
            ],
        ];

        foreach ($invoicesData as $data) {
            $so = $data['order'];
            if (!$so) continue;

            $invoice = Invoice::create([
                'branch_id' => $branch->id,
                'invoice_number' => $data['invoice_number'],
                'order_id' => $so->id,
                'customer_id' => $so->customer_id,
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'],
                'currency' => $so->currency,
                'exchange_rate_to_base' => $so->exchange_rate_to_base,
                'subtotal' => $data['subtotal'],
                'tax_total' => $data['tax_total'],
                'discount_total' => 0,
                'grand_total' => $data['grand_total'],
                'status' => $data['status'],
                'notes' => $data['notes'],
                'created_by' => $admin->id,
                'updated_by' => $admin->id,
            ]);

            foreach ($so->items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_type' => $item->item_type,
                    'item_id' => $item->item_id,
                    'quantity' => $item->quantity,
                    'unit_id' => $item->unit_id,
                    'unit_price' => $item->unit_price,
                    'line_total' => $item->line_total,
                    'original_order_item_id' => $item->id,
                ]);
            }
        }
    }
}
