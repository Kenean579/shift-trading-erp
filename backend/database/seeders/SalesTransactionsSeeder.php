<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\SalesOrderStatus;
use App\Models\Unit;
use App\Models\User;
use App\Models\Branch;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SalesTransactionsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $customers = Customer::all();
        $users = User::all();
        $products = Product::all();
        $units = Unit::all();
        $statuses = SalesOrderStatus::all();
        $branch = Branch::first();

        if ($customers->isEmpty() || $products->isEmpty() || $users->isEmpty() || $units->isEmpty() || $statuses->isEmpty()) {
            return;
        }

        // Create 10 Sales Orders
        for ($i = 0; $i < 10; $i++) {
            $order = SalesOrder::create([
                'branch_id' => $branch ? $branch->id : null,
                'order_number' => 'SO-'.strtoupper(Str::random(8)),
                'customer_id' => $customers->random()->id,
                'salesperson_id' => $users->random()->id,
                'status_id' => $statuses->random()->id,
                'order_date' => $faker->date(),
                'currency' => 'USD',
                'exchange_rate_to_base' => 1.0,
                'shipping_address' => $faker->address(),
                'notes' => $faker->sentence(),
                'created_by' => $users->random()->id,
                'updated_by' => $users->random()->id,
            ]);

            // Create 2-5 items per SO
            $itemCount = rand(2, 5);
            for ($j = 0; $j < $itemCount; $j++) {
                $qty = $faker->randomFloat(2, 5, 50);
                $price = $faker->randomFloat(2, 20, 100);
                SalesOrderItem::create([
                    'order_id' => $order->id,
                    'item_type' => 'App\\Models\\Product',
                    'item_id' => $products->random()->id,
                    'quantity' => $qty,
                    'unit_id' => $units->random()->id,
                    'unit_price' => $price,
                    'line_total' => $qty * $price,
                ]);
            }
        }
    }
}
