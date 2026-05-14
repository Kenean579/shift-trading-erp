<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\SalesOrder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SalesOrderFactory extends Factory
{
    protected $model = SalesOrder::class;

    public function definition(): array
    {
        return [
            'order_number' => $this->faker->unique()->bothify('SO-####'),
            'customer_id' => Customer::factory(),
            'salesperson_id' => User::factory(),
            'status_id' => 1, // drafted or similar from seeder
            'order_date' => now()->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 1.0,
            'created_by' => User::first()?->id ?? 1,
            'updated_by' => User::first()?->id ?? 1,
        ];
    }
}
