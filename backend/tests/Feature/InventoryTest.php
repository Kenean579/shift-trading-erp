<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Product;
use App\Models\StockItem;
use App\Models\Warehouse;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    public function test_can_create_batch_and_stock_item()
    {
        $admin = $this->actingAsAdmin();
        $product = Product::factory()->create(['created_by' => $admin->id, 'updated_by' => $admin->id]);
        $warehouse = Warehouse::first();

        // create batch
        $batchData = [
            'product_id' => $product->id,
            'batch_number' => 'BATCH-001',
            'quality_grade' => 'A',
        ];
        $batchResponse = $this->postJson('/api/batches', $batchData);
        $batchResponse->assertStatus(201);

        // create stock item
        $stockPayload = [
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'batch_id' => $batchResponse->json('data.id'),
            'quantity_on_hand' => 1000,
        ];
        $this->postJson('/api/stock-items', $stockPayload)->assertStatus(201);

        $this->assertDatabaseHas('stock_items', [
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'quantity_on_hand' => 1000,
        ]);
    }

    /** @test */
    public function stock_adjustment_creates_movement()
    {
        $admin = $this->actingAsAdmin();
        $product = Product::factory()->create(['created_by' => $admin->id, 'updated_by' => $admin->id]);
        $warehouse = Warehouse::first();
        $batch = Batch::factory()->for($product)->create(['batch_number' => 'BATCH-ADJ']);
        $stockItem = StockItem::factory()->create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'batch_id' => $batch->id,
            'quantity_on_hand' => 500,
        ]);

        $response = $this->postJson('/api/stock-movements', [
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'batch_id' => $batch->id,
            'quantity_change' => 50,
            'movement_type' => 'adjustment',
            'unit_id' => $product->base_unit_id,
            'notes' => 'test adjustment',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('stock_movements', ['quantity_change' => 50]);
        // stock item quantity should now be 550
        $this->assertEquals(550, $stockItem->fresh()->quantity_on_hand);
    }
}
