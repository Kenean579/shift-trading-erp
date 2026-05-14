<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Customer;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\SalesOrderStatus;
use App\Models\StockItem;
use App\Models\Unit;
use App\Models\Warehouse;
use Tests\TestCase;

class SalesOrderInvoicingTest extends TestCase
{
    public function test_can_convert_order_to_invoice_and_deduct_stock()
    {
        $admin = $this->actingAsAdmin();
        $customer = Customer::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create(['created_by' => $admin->id]);
        $batch = Batch::factory()->create(['product_id' => $product->id]);
        $unit = Unit::first();
        $status = SalesOrderStatus::firstOrCreate(['name' => 'Draft']);

        // 1. Prepare Stock
        StockItem::create([
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'batch_id' => $batch->id,
            'quantity_on_hand' => 500,
        ]);

        // 2. Create Sales Order
        $order = SalesOrder::create([
            'order_number' => 'SO-INV-001',
            'customer_id' => $customer->id,
            'order_date' => now()->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 1.0,
            'status_id' => $status->id,
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'batch_id' => $batch->id,
            'quantity' => 200,
            'unit_id' => $unit->id,
            'unit_price' => 75,
            'line_total' => 15000,
        ]);

        // 3. Convert to Invoice
        $response = $this->postJson("/api/sales-orders/{$order->id}/convert-to-invoice");

        $response->assertStatus(201);

        // 4. Verify Stock Deduction
        $this->assertDatabaseHas('stock_items', [
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'quantity_on_hand' => 300, // 500 - 200
        ]);

        // 5. Verify Stock Movement
        $this->assertDatabaseHas('stock_movements', [
            'movement_type' => 'sale',
            'quantity_change' => -200,
            'reference_type' => 'Invoice',
        ]);
    }
}
