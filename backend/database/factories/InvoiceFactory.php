<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'invoice_number' => $this->faker->unique()->bothify('INV-####'),
            'customer_id' => Customer::factory(),
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(30)->toDateString(),
            'currency' => 'USD',
            'exchange_rate_to_base' => 1.0,
            'subtotal' => 0,
            'tax_total' => 0,
            'grand_total' => 0,
            'status' => 'unpaid',
            'created_by' => User::first()?->id ?? 1,
            'updated_by' => User::first()?->id ?? 1,
        ];
    }
}
