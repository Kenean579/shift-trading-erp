<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\StockItem;
use App\Models\Supplier;
use App\Models\SupplierInvoice;
use App\Models\SupplierPayment;
use App\Models\TransactionTax;
use App\Models\Warehouse;
use Carbon\Carbon;
use Tests\TestCase;

class ReportTest extends TestCase
{
    public function test_can_retrieve_sales_report_structure()
    {
        $admin = $this->actingAsAdmin();

        // Create some data to report on
        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['created_by' => $admin->id]);

        $order = SalesOrder::create([
            'order_number' => 'RPT-001',
            'customer_id' => $customer->id,
            'order_date' => now()->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 1.0,
            'status_id' => 1,
            'subtotal' => 1000,
            'tax_total' => 0,
            'grand_total' => 1000,
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        $response = $this->getJson('/api/reports/profit-loss?start_date='.now()->subDays(7)->toDateString());

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['revenue', 'cogs', 'expenses', 'net_profit'],
            ]);
    }

    public function test_inventory_report_shows_stock_levels()
    {
        $admin = $this->actingAsAdmin();
        $product = Product::factory()->create(['created_by' => $admin->id, 'updated_by' => $admin->id]);
        $warehouse = Warehouse::factory()->create();
        $batch = \App\Models\Batch::factory()->create(['product_id' => $product->id]);

        StockItem::factory()->create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'batch_id' => $batch->id,
            'quantity_on_hand' => 125,
            'quantity_reserved' => 25,
        ]);

        $response = $this->getJson('/api/reports/inventory?product_id='.$product->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.summary.total_stock_lines', 1)
            ->assertJsonPath('data.summary.total_available_quantity', 100)
            ->assertJsonStructure([
                'data' => [
                    'summary' => [
                        'total_stock_lines',
                        'total_quantity_on_hand',
                        'total_quantity_reserved',
                        'total_available_quantity',
                        'estimated_inventory_value_base',
                        'low_stock_count',
                    ],
                    'items',
                ],
            ]);
    }

    public function test_cash_flow_report_aggregates_inflows_and_outflows()
    {
        $admin = $this->actingAsAdmin();
        $reportDate = Carbon::create(2030, 1, 15);

        $customer = Customer::factory()->create();
        $invoice = Invoice::factory()->create([
            'customer_id' => $customer->id,
            'issue_date' => $reportDate->toDateString(),
            'due_date' => $reportDate->copy()->addDays(7)->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 2,
            'grand_total' => 500,
            'tax_total' => 50,
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        $paymentMethod = PaymentMethod::first();
        Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => 100,
            'currency' => 'USD',
            'exchange_rate_to_base' => 2,
            'payment_date' => $reportDate->toDateString(),
            'payment_method_id' => $paymentMethod->id,
            'created_by' => $admin->id,
        ]);

        $supplier = Supplier::factory()->create();
        $supplierInvoice = SupplierInvoice::create([
            'invoice_number' => 'SUP-RPT-001',
            'supplier_id' => $supplier->id,
            'issue_date' => $reportDate->toDateString(),
            'due_date' => $reportDate->copy()->addDays(5)->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 2,
            'subtotal' => 100,
            'tax_total' => 10,
            'grand_total' => 110,
            'status' => 'unpaid',
            'created_by' => $admin->id,
        ]);

        SupplierPayment::create([
            'supplier_invoice_id' => $supplierInvoice->id,
            'amount' => 40,
            'currency' => 'USD',
            'exchange_rate_to_base' => 2,
            'payment_date' => $reportDate->toDateString(),
            'payment_method_id' => $paymentMethod->id,
            'created_by' => $admin->id,
        ]);

        $expenseCategory = Category::factory()->create(['type' => 'expense']);
        Expense::create([
            'description' => 'Transport',
            'amount' => 25,
            'currency' => 'USD',
            'exchange_rate_to_base' => 2,
            'expense_date' => $reportDate->toDateString(),
            'category_id' => $expenseCategory->id,
            'created_by' => $admin->id,
        ]);

        $response = $this->getJson('/api/reports/cash-flow?start_date='.$reportDate->copy()->subDay()->toDateString().'&end_date='.$reportDate->copy()->addDay()->toDateString());

        $response->assertStatus(200)
            ->assertJsonPath('data.summary.cash_in', 200)
            ->assertJsonPath('data.summary.cash_out', 130)
            ->assertJsonPath('data.summary.net_cash_flow', 70);
    }

    public function test_tax_liability_report_summarizes_output_and_input_tax()
    {
        $admin = $this->actingAsAdmin();
        $reportDate = Carbon::create(2030, 2, 10);

        $customer = Customer::factory()->create();
        $invoice = Invoice::factory()->create([
            'customer_id' => $customer->id,
            'issue_date' => $reportDate->toDateString(),
            'due_date' => $reportDate->copy()->addDays(10)->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 2,
            'tax_total' => 50,
            'grand_total' => 500,
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        $supplier = Supplier::factory()->create();
        SupplierInvoice::create([
            'invoice_number' => 'SUP-TAX-001',
            'supplier_id' => $supplier->id,
            'issue_date' => $reportDate->toDateString(),
            'due_date' => $reportDate->copy()->addDays(5)->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 2,
            'subtotal' => 100,
            'tax_total' => 15,
            'grand_total' => 115,
            'status' => 'unpaid',
            'created_by' => $admin->id,
        ]);

        TransactionTax::create([
            'transaction_type' => 'invoice_item',
            'transaction_id' => 1,
            'tax_rule_id' => 1,
            'tax_amount' => 50,
            'tax_rate_applied' => 10,
            'created_at' => $reportDate,
        ]);

        $response = $this->getJson('/api/reports/tax-liability?start_date='.$reportDate->copy()->subDay()->toDateString().'&end_date='.$reportDate->copy()->addDay()->toDateString());

        $response->assertStatus(200)
            ->assertJsonPath('data.summary.output_tax_collected_base', 100)
            ->assertJsonPath('data.summary.input_tax_paid_base', 30)
            ->assertJsonPath('data.summary.net_tax_liability_base', 70)
            ->assertJsonStructure([
                'data' => [
                    'period',
                    'summary',
                    'by_rule',
                ],
            ]);
    }
}
