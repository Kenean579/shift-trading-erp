<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\StockItem;
use App\Models\Warehouse;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    public function test_can_record_payment_and_update_invoice_status()
    {
        $admin = $this->actingAsAdmin();
        // Setup: create order and convert to invoice
        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['created_by' => $admin->id, 'updated_by' => $admin->id]);
        $warehouse = Warehouse::first();
        $batch = Batch::factory()->for($product)->create(['batch_number' => 'INV-BATCH']);
        StockItem::factory()->create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'batch_id' => $batch->id,
            'quantity_on_hand' => 50,
        ]);
        $order = SalesOrder::factory()->create([
            'customer_id' => $customer->id,
            'currency' => 'USD',
            'exchange_rate_to_base' => 56.5,
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'batch_id' => $batch->id,
            'quantity' => 2,
            'unit_id' => $product->base_unit_id,
            'unit_price' => 200,
            'line_total' => 400,
        ]);
        $invoiceResponse = $this->postJson("/api/sales-orders/{$order->id}/convert-to-invoice");
        $invoiceId = $invoiceResponse->json('data.id');

        $paymentMethod = PaymentMethod::first();
        $payResponse = $this->postJson("/api/invoices/{$invoiceId}/record-payment", [
            'amount' => 400,
            'currency' => 'USD',
            'payment_date' => now()->toDateString(),
            'payment_method_id' => $paymentMethod->id,
            'exchange_rate_to_base' => 56.5,
        ]);

        $payResponse->assertStatus(200);
        $this->assertEquals('paid', Invoice::find($invoiceId)->status);
    }

    public function test_partial_payment_uses_base_currency_when_updating_status()
    {
        $admin = $this->actingAsAdmin();

        $invoice = Invoice::factory()->create([
            'currency' => 'USD',
            'exchange_rate_to_base' => 50,
            'grand_total' => 100,
            'status' => 'unpaid',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        $paymentMethod = PaymentMethod::first();

        $response = $this->postJson("/api/invoices/{$invoice->id}/record-payment", [
            'amount' => 50,
            'currency' => 'EUR',
            'payment_date' => now()->toDateString(),
            'payment_method_id' => $paymentMethod->id,
            'exchange_rate_to_base' => 20,
        ]);

        $response->assertStatus(200);
        $this->assertEquals('partially_paid', $invoice->fresh()->status);
    }
}
