<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Tests\TestCase;

class PaymentLifecycleTest extends TestCase
{
    public function test_direct_payment_crud_recalculates_invoice_status(): void
    {
        $admin = $this->actingAsAdmin();
        $customer = Customer::factory()->create();
        $paymentMethod = PaymentMethod::first();

        $invoice = Invoice::factory()->create([
            'customer_id' => $customer->id,
            'currency' => 'USD',
            'exchange_rate_to_base' => 10,
            'grand_total' => 100,
            'status' => 'unpaid',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        $create = $this->postJson('/api/payments', [
            'invoice_id' => $invoice->id,
            'amount' => 40,
            'currency' => 'USD',
            'exchange_rate_to_base' => 10,
            'payment_date' => now()->toDateString(),
            'payment_method_id' => $paymentMethod->id,
        ]);

        $create->assertStatus(201);
        $paymentId = $create->json('data.id');
        $this->assertEquals('partially_paid', $invoice->fresh()->status);

        $update = $this->putJson("/api/payments/{$paymentId}", [
            'invoice_id' => $invoice->id,
            'amount' => 100,
            'currency' => 'USD',
            'exchange_rate_to_base' => 10,
            'payment_date' => now()->toDateString(),
            'payment_method_id' => $paymentMethod->id,
        ]);

        $update->assertStatus(200);
        $this->assertEquals('paid', $invoice->fresh()->status);

        $delete = $this->deleteJson("/api/payments/{$paymentId}");
        $delete->assertStatus(200);
        $this->assertEquals('unpaid', $invoice->fresh()->status);
    }
}
