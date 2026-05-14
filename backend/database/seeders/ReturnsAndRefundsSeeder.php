<?php

namespace Database\Seeders;

use App\Models\CreditNote;
use App\Models\CreditNoteItem;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Refund;
use App\Models\SalesOrder;
use App\Models\SalesReturn;
use App\Models\SalesReturnItem;
use App\Models\Unit;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ReturnsAndRefundsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $customers = Customer::all();
        $users = User::all();
        $products = Product::all();
        $units = Unit::all();
        $orders = SalesOrder::all();
        $invoices = Invoice::all();
        $paymentMethods = PaymentMethod::all();

        if ($customers->isEmpty() || $products->isEmpty() || $users->isEmpty() || $units->isEmpty() || $orders->isEmpty() || $invoices->isEmpty() || $paymentMethods->isEmpty()) {
            return;
        }

        // Create 5 Sales Returns
        for ($i = 0; $i < 5; $i++) {
            $return = SalesReturn::create([
                'return_number' => 'RET-'.strtoupper(Str::random(8)),
                'order_id' => $orders->random()->id,
                'customer_id' => $customers->random()->id,
                'return_date' => $faker->date(),
                'reason' => $faker->sentence(),
                'status' => $faker->randomElement(['pending', 'approved', 'completed']),
                'created_by' => $users->random()->id,
                'updated_by' => $users->random()->id,
            ]);

            // Create 1-3 items per return
            $itemCount = rand(1, 3);
            for ($j = 0; $j < $itemCount; $j++) {
                $qty = $faker->randomFloat(2, 1, 10);
                SalesReturnItem::create([
                    'return_id' => $return->id,
                    'product_id' => $products->random()->id,
                    'quantity_returned' => $qty,
                    'unit_id' => $units->random()->id,
                ]);
            }

            // Sometimes create a credit note for the return
            if ($faker->boolean(70)) {
                $creditNote = CreditNote::create([
                    'credit_note_number' => 'CN-'.strtoupper(Str::random(8)),
                    'return_id' => $return->id,
                    'customer_id' => $return->customer_id,
                    'issue_date' => $faker->date(),
                    'currency' => 'USD',
                    'exchange_rate_to_base' => 1.0,
                    'total_amount' => 0,
                    'status' => $faker->randomElement(['draft', 'issued', 'applied']),
                    'reason' => $faker->sentence(),
                    'created_by' => $users->random()->id,
                ]);

                $totalAmount = 0;
                $cnItemCount = rand(1, 3);
                for ($k = 0; $k < $cnItemCount; $k++) {
                    $qty = $faker->randomFloat(2, 1, 10);
                    $price = $faker->randomFloat(2, 10, 50);
                    $lineTotal = $qty * $price;
                    $totalAmount += $lineTotal;

                    CreditNoteItem::create([
                        'credit_note_id' => $creditNote->id,
                        'product_id' => $products->random()->id,
                        'quantity' => $qty,
                        'unit_price' => $price,
                        'line_total' => $lineTotal,
                    ]);
                }

                $creditNote->update([
                    'total_amount' => $totalAmount,
                ]);

                // Sometimes create a refund for the credit note
                // Note: Refunds are linked to returns in this schema
                if ($faker->boolean(30)) {
                    Refund::create([
                        'return_id' => $return->id,
                        'credit_note_id' => $creditNote->id,
                        'amount' => $creditNote->total_amount,
                        'currency' => 'USD',
                        'exchange_rate_to_base' => 1.0,
                        'refund_date' => $faker->date(),
                        'payment_method_id' => $paymentMethods->random()->id,
                        'reference_number' => 'REF-'.strtoupper(Str::random(8)),
                        'notes' => $faker->sentence(),
                        'created_by' => $users->random()->id,
                    ]);
                }
            }
        }
    }
}
