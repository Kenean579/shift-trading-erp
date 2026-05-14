<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Customer;
use App\Models\Product;
use App\Models\StockItem;
use App\Models\Unit;
use App\Models\Warehouse;
use Tests\TestCase;

class SalesOrderTest extends TestCase
{
    public function test_can_create_sales_order_and_convert_to_invoice()
    {
        // Prepare stock
        $admin = $this->actingAsAdmin();
        $customer = Customer::factory()->create();
        $product = Product::factory()->create([
            'base_unit_id' => Unit::first()->id,
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);
        $warehouse = Warehouse::first();
        $batch = Batch::factory()->for($product)->create(['batch_number' => 'SO-TEST']);
        StockItem::factory()->create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'batch_id' => $batch->id,
            'quantity_on_hand' => 1000,
        ]);

        // create order
        $orderPayload = [
            'order_number' => 'SO-'.strtoupper(\Str::random(8)),
            'customer_id' => $customer->id,
            'order_date' => now()->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 56.5,
            'status_id' => 1, // Draft/Pending
            'items' => [
                [
                    'product_id' => $product->id,
                    'batch_id' => $batch->id,
                    'quantity' => 10,
                    'unit_id' => $product->base_unit_id,
                    'unit_price' => 100,
                ],
            ],
        ];
        $orderResponse = $this->postJson('/api/sales-orders', $orderPayload);
        $orderResponse->assertStatus(201);
        $orderId = $orderResponse->json('data.id');

        // convert to invoice
        $convertResponse = $this->postJson("/api/sales-orders/{$orderId}/convert-to-invoice");
        $convertResponse->assertStatus(201)
            ->assertJsonStructure(['data' => ['id', 'invoice_number']]);

        // verify stock is decremented
        $this->assertEquals(990, StockItem::where('product_id', $product->id)->first()->quantity_on_hand);
    }

    /** @test */
    public function sales_order_requires_stock_to_exist()
    {
        $admin = $this->actingAsAdmin();
        $customer = Customer::factory()->create();
        $product = Product::factory()->create([
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        $orderPayload = [
            'order_number' => 'SO-FAIL',
            'customer_id' => $customer->id,
            'order_date' => now()->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 56.5,
            'status_id' => 1,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 10, 'unit_id' => Unit::first()->id, 'unit_price' => 100],
            ],
        ];

        $response = $this->postJson('/api/sales-orders', $orderPayload);
        $response->assertStatus(422); // validation error due to insufficient stock
    }
}
