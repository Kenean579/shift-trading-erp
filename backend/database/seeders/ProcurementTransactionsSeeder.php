<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Models\Branch;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProcurementTransactionsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $suppliers = Supplier::all();
        $users = User::all();
        $products = Product::all();
        $units = Unit::all();
        $branch = Branch::first();

        if ($suppliers->isEmpty() || $products->isEmpty() || $users->isEmpty() || $units->isEmpty()) {
            return;
        }

        // Create 10 Purchase Orders
        for ($i = 0; $i < 10; $i++) {
            $po = PurchaseOrder::create([
                'branch_id' => $branch ? $branch->id : null,
                'po_number' => 'PO-'.strtoupper(Str::random(8)),
                'supplier_id' => $suppliers->random()->id,
                'order_date' => $faker->date(),
                'expected_delivery' => $faker->date(),
                'currency' => 'USD',
                'exchange_rate_to_base' => 1.0,
                'status' => $faker->randomElement(['draft', 'sent', 'received']),
                'notes' => $faker->sentence(),
                'created_by' => $users->random()->id,
                'updated_by' => $users->random()->id,
            ]);

            // Create 2-5 items per PO
            $itemCount = rand(2, 5);
            for ($j = 0; $j < $itemCount; $j++) {
                $qty = $faker->randomFloat(2, 10, 100);
                $price = $faker->randomFloat(2, 5, 50);
                PurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'product_id' => $products->random()->id,
                    'quantity' => $qty,
                    'unit_id' => $units->random()->id,
                    'unit_price' => $price,
                    'line_total' => $qty * $price,
                ]);
            }
        }
    }
}
