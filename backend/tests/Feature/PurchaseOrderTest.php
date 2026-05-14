<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use Tests\TestCase;

class PurchaseOrderTest extends TestCase
{
    public function test_can_create_purchase_order_with_items()
    {
        $admin = $this->actingAsAdmin();
        $supplier = Supplier::factory()->create();
        $product = Product::factory()->create(['created_by' => $admin->id]);
        $unit = Unit::first();

        $payload = [
            'po_number' => 'PO-'.strtoupper(\Str::random(8)),
            'supplier_id' => $supplier->id,
            'order_date' => now()->toDateString(),
            'expected_delivery' => now()->addDays(7)->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 1.0,
            'status' => 'draft',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 100,
                    'unit_id' => $unit->id,
                    'unit_price' => 50,
                ],
            ],
        ];

        $response = $this->postJson('/api/purchase-orders', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.status', 'draft');

        $this->assertDatabaseHas('purchase_orders', ['supplier_id' => $supplier->id]);
        $this->assertDatabaseHas('purchase_order_items', [
            'product_id' => $product->id,
            'quantity' => 100,
            'unit_price' => 50,
        ]);
    }

    public function test_cannot_create_po_without_items()
    {
        $this->actingAsAdmin();
        $supplier = Supplier::factory()->create();

        $payload = [
            'po_number' => 'PO-FAIL',
            'supplier_id' => $supplier->id,
            'order_date' => now()->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 1.0,
            'status' => 'draft',
            'items' => [],
        ];

        $response = $this->postJson('/api/purchase-orders', $payload);
        $response->assertStatus(422);
    }
}
