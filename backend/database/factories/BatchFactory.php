<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class BatchFactory extends Factory
{
    protected $model = Batch::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'batch_number' => $this->faker->unique()->bothify('BATCH-####'),
            'production_date' => now()->subDays(10),
            'expiry_date' => now()->addYear(),
            'origin' => $this->faker->country(),
            'quality_grade' => 'A',
        ];
    }
}
