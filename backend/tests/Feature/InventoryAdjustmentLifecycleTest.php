<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Product;
use App\Models\Unit;
use App\Models\Warehouse;
use Tests\TestCase;

class InventoryAdjustmentLifecycleTest extends TestCase
{
    public function test_approved_inventory_adjustment_updates_stock_and_creates_movement(): void
    {
        $admin = $this->actingAsAdmin();
        $warehouse = Warehouse::factory()->create();
        $product = Product::factory()->create(['created_by' => $admin->id, 'updated_by' => $admin->id]);
        $batch = Batch::factory()->create(['product_id' => $product->id]);
        $unit = Unit::first();

        $response = $this->postJson('/api/inventory-adjustments', [
            'adjustment_number' => 'ADJ-001',
            'warehouse_id' => $warehouse->id,
            'adjustment_date' => now()->toDateString(),
            'reason' => 'Initial correction',
            'status' => 'approved',
            'items' => [
                [
                    'product_id' => $product->id,
                    'batch_id' => $batch->id,
                    'quantity_change' => 15,
                    'unit_id' => $unit->id,
                    'reason' => 'Counted extra stock',
                ],
            ],
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('stock_items', [
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'batch_id' => $batch->id,
            'quantity_on_hand' => 15,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'batch_id' => $batch->id,
            'movement_type' => 'adjustment',
            'quantity_change' => 15,
            'reference_type' => \App\Models\InventoryAdjustment::class,
        ]);
    }
}
