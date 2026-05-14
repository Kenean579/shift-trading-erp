<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\GoodsReceipt;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\Warehouse;
use Tests\TestCase;

class GoodsReceiptReversalTest extends TestCase
{
    public function test_deleting_goods_receipt_reverses_stock_and_purchase_order_progress(): void
    {
        $admin = $this->actingAsAdmin();
        $supplier = Supplier::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create(['created_by' => $admin->id, 'updated_by' => $admin->id]);
        $batch = Batch::factory()->create(['product_id' => $product->id]);
        $unit = Unit::first();

        $po = PurchaseOrder::create([
            'po_number' => 'PO-REV-001',
            'supplier_id' => $supplier->id,
            'order_date' => now()->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 1,
            'status' => 'sent',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        $poItem = $po->items()->create([
            'product_id' => $product->id,
            'quantity' => 20,
            'unit_id' => $unit->id,
            'unit_price' => 10,
            'line_total' => 200,
        ]);

        $createResponse = $this->postJson('/api/goods-receipts', [
            'receipt_number' => 'GR-REV-001',
            'purchase_order_id' => $po->id,
            'supplier_id' => $supplier->id,
            'warehouse_id' => $warehouse->id,
            'receipt_date' => now()->toDateString(),
            'items' => [
                [
                    'purchase_order_item_id' => $poItem->id,
                    'product_id' => $product->id,
                    'batch_id' => $batch->id,
                    'quantity_received' => 20,
                    'unit_id' => $unit->id,
                    'cost_per_unit' => 10,
                ],
            ],
        ]);

        $createResponse->assertStatus(201);
        $receiptId = $createResponse->json('data.id');

        $deleteResponse = $this->deleteJson("/api/goods-receipts/{$receiptId}");
        $deleteResponse->assertStatus(200);

        $this->assertDatabaseHas('stock_items', [
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'batch_id' => $batch->id,
            'quantity_on_hand' => 0,
        ]);

        $this->assertEquals('sent', $po->fresh()->status);
        $this->assertEquals(0, (float) $poItem->fresh()->received_quantity);
        $this->assertDatabaseMissing('goods_receipts', ['id' => $receiptId]);
    }
}
