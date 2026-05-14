<?php

namespace Tests\Feature;

use App\Models\PaymentMethod;
use App\Models\Supplier;
use App\Models\SupplierInvoice;
use Tests\TestCase;

class SupplierInvoicePaymentTest extends TestCase
{
    public function test_supplier_invoice_partial_payment_sets_partially_paid_status(): void
    {
        $admin = $this->actingAsAdmin();
        $supplier = Supplier::factory()->create();
        $paymentMethod = PaymentMethod::first();

        $invoice = SupplierInvoice::create([
            'invoice_number' => 'SUP-PAY-001',
            'supplier_id' => $supplier->id,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(14)->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 40,
            'subtotal' => 100,
            'tax_total' => 0,
            'grand_total' => 100,
            'status' => 'unpaid',
            'created_by' => $admin->id,
        ]);

        $response = $this->postJson("/api/supplier-invoices/{$invoice->id}/record-payment", [
            'amount' => 25,
            'payment_method_id' => $paymentMethod->id,
            'payment_date' => now()->toDateString(),
        ]);

        $response->assertStatus(201);
        $this->assertEquals('partially_paid', $invoice->fresh()->status);
    }

    public function test_direct_supplier_payment_crud_recalculates_supplier_invoice_status(): void
    {
        $admin = $this->actingAsAdmin();
        $supplier = Supplier::factory()->create();
        $paymentMethod = PaymentMethod::first();

        $invoice = SupplierInvoice::create([
            'invoice_number' => 'SUP-PAY-002',
            'supplier_id' => $supplier->id,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(14)->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 20,
            'subtotal' => 100,
            'tax_total' => 0,
            'grand_total' => 100,
            'status' => 'unpaid',
            'created_by' => $admin->id,
        ]);

        $create = $this->postJson('/api/supplier-payments', [
            'supplier_invoice_id' => $invoice->id,
            'amount' => 30,
            'currency' => 'USD',
            'exchange_rate_to_base' => 20,
            'payment_date' => now()->toDateString(),
            'payment_method_id' => $paymentMethod->id,
        ]);

        $create->assertStatus(201);
        $paymentId = $create->json('data.id');
        $this->assertEquals('partially_paid', $invoice->fresh()->status);

        $update = $this->putJson("/api/supplier-payments/{$paymentId}", [
            'supplier_invoice_id' => $invoice->id,
            'amount' => 100,
            'currency' => 'USD',
            'exchange_rate_to_base' => 20,
            'payment_date' => now()->toDateString(),
            'payment_method_id' => $paymentMethod->id,
        ]);

        $update->assertStatus(200);
        $this->assertEquals('paid', $invoice->fresh()->status);

        $delete = $this->deleteJson("/api/supplier-payments/{$paymentId}");
        $delete->assertStatus(200);
        $this->assertEquals('unpaid', $invoice->fresh()->status);
    }
}
