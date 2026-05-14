<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\TaxRule;
use App\Services\TaxService;
use Tests\TestCase;

class TaxTest extends TestCase
{
    public function test_tax_rule_is_applied_when_creating_invoice_from_order()
    {
        $admin = $this->actingAsAdmin();
        // Create a customer in Ethiopia (so local VAT 15% applies)
        $customer = Customer::factory()->create([
            'country' => 'ET',
            'currency_preference' => 'ETB',
        ]);
        $product = Product::factory()->create(['created_by' => $admin->id, 'updated_by' => $admin->id]);

        $taxRule = TaxRule::firstOrCreate([
            'name' => 'VAT Local 15%',
            'conditions' => ['customer_country' => 'ET'],
            'tax_rate' => 15,
            'tax_type' => 'percentage',
        ]);

        // Simulate: create an invoice with a line that should have tax
        $invoice = Invoice::factory()->create([
            'customer_id' => $customer->id,
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1,
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);
        $item = InvoiceItem::factory()->for($invoice)->for($product)->create([
            'unit_price' => 100,
            'quantity' => 1,
            'line_total' => 100,
            'unit_id' => $product->base_unit_id,
        ]);

        // Call the tax calculation service manually
        $taxService = app(TaxService::class);
        $taxes = $taxService->calculateForItem($item);

        $this->assertNotEmpty($taxes);
        $this->assertEquals(15, $taxes[0]['tax_amount']);
    }

    public function test_export_customer_gets_zero_tax()
    {
        $admin = $this->actingAsAdmin();
        $customer = Customer::factory()->create(['country' => 'KE']);
        $product = Product::factory()->create(['created_by' => $admin->id, 'updated_by' => $admin->id]);

        $invoice = Invoice::factory()->create([
            'customer_id' => $customer->id,
            'currency' => 'USD',
            'exchange_rate_to_base' => 56.5,
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);
        $item = InvoiceItem::factory()->for($invoice)->for($product)->create([
            'unit_price' => 500,
            'quantity' => 1,
            'line_total' => 500,
            'unit_id' => $product->base_unit_id,
        ]);

        $taxService = app(TaxService::class);
        $taxes = $taxService->calculateForItem($item);

        $this->assertCount(1, $taxes);
        $this->assertEquals(0, $taxes[0]['tax_amount']);
    }
}
