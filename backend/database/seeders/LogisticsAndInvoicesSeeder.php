<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\Unit;
use App\Models\User;
use App\Models\Branch;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LogisticsAndInvoicesSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $customers = Customer::all();
        $users = User::all();
        $products = Product::all();
        $units = Unit::all();
        $orders = SalesOrder::all();
        $paymentMethods = PaymentMethod::all();
        $branch = Branch::first();

        if ($customers->isEmpty() || $products->isEmpty() || $users->isEmpty() || $units->isEmpty() || $paymentMethods->isEmpty()) {
            return;
        }

        // Create 10 Invoices
        for ($i = 0; $i < 10; $i++) {
            $invoice = Invoice::create([
                'branch_id' => $branch ? $branch->id : null,
                'invoice_number' => 'INV-'.strtoupper(Str::random(8)),
                'customer_id' => $customers->random()->id,
                'order_id' => $orders->count() > 0 ? $orders->random()->id : null,
                'issue_date' => $faker->date(),
                'due_date' => $faker->date(),
                'currency' => 'USD',
                'exchange_rate_to_base' => 1.0,
                'subtotal' => 0,
                'tax_total' => 0,
                'grand_total' => 0,
                'status' => $faker->randomElement(['unpaid', 'partially_paid', 'paid']),
                'notes' => $faker->sentence(),
                'created_by' => $users->random()->id,
                'updated_by' => $users->random()->id,
            ]);

            $subtotal = 0;
            // Create 2-5 items per Invoice
            $itemCount = rand(2, 5);
            for ($j = 0; $j < $itemCount; $j++) {
                $qty = $faker->randomFloat(2, 5, 50);
                $price = $faker->randomFloat(2, 20, 100);
                $lineTotal = $qty * $price;
                $subtotal += $lineTotal;

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_type' => 'App\\Models\\Product',
                    'item_id' => $products->random()->id,
                    'quantity' => $qty,
                    'unit_id' => $units->random()->id,
                    'unit_price' => $price,
                    'line_total' => $lineTotal,
                ]);
            }

            $invoice->update([
                'subtotal' => $subtotal,
                'grand_total' => $subtotal,
            ]);

            if ($invoice->status == 'paid' || $invoice->status == 'partially_paid') {
                Payment::create([
                    'invoice_id' => $invoice->id,
                    'amount' => $invoice->status == 'paid' ? $invoice->grand_total : $invoice->grand_total / 2,
                    'currency' => 'USD',
                    'exchange_rate_to_base' => 1.0,
                    'payment_date' => $faker->date(),
                    'payment_method_id' => $paymentMethods->random()->id,
                    'reference_number' => 'REF-'.strtoupper(Str::random(8)),
                    'created_by' => $users->random()->id,
                ]);
            }
        }
    }
}
