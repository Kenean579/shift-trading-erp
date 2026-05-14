<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\Warehouse;
use Tests\TestCase;

class GoodsReceiptTest extends TestCase
{
    public function test_can_receive_goods_and_update_stock()
    {
        $admin = $this->actingAsAdmin();
        $supplier = Supplier::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create(['created_by' => $admin->id]);
        $batch = Batch::factory()->create(['product_id' => $product->id]);
        $unit = Unit::first();

        // 1. Create a PO first
        $po = PurchaseOrder::create([
            'po_number' => 'PO-RCV-001',
            'supplier_id' => $supplier->id,
            'order_date' => now()->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 1.0,
            'status' => 'sent',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        $poItem = $po->items()->create([
            'product_id' => $product->id,
            'quantity' => 100,
            'unit_id' => $unit->id,
            'unit_price' => 50,
            'line_total' => 5000,
        ]);

        // 2. Receive the goods
        $payload = [
            'receipt_number' => 'GRN-001',
            'purchase_order_id' => $po->id,
            'supplier_id' => $supplier->id,
            'warehouse_id' => $warehouse->id,
            'receipt_date' => now()->toDateString(),
            'items' => [
                [
                    'purchase_order_item_id' => $poItem->id,
                    'product_id' => $product->id,
                    'batch_id' => $batch->id,
                    'quantity_received' => 100,
                    'unit_id' => $unit->id,
                    'cost_per_unit' => 50,
                ],
            ],
        ];

        $response = $this->postJson('/api/goods-receipts', $payload);

        $response->assertStatus(201);

        // 3. Verify Stock Update
        $this->assertDatabaseHas('stock_items', [
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'quantity_on_hand' => 100,
        ]);

        // 4. Verify PO status update
        $this->assertEquals('received', $po->fresh()->status);
        $this->assertEquals(100, $poItem->fresh()->received_quantity);

        // 5. Verify Stock Movement
        $this->assertDatabaseHas('stock_movements', [
            'movement_type' => 'purchase',
            'quantity_change' => 100,
            'reference_type' => 'GoodsReceipt',
        ]);
    }
}
