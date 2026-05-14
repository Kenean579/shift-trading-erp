<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'sku' => $this->faker->unique()->bothify('PROD-####'),
            'description' => $this->faker->sentence(),
            'base_unit_id' => Unit::first()?->id ?? 1,
            'is_active' => true,
            'created_by' => User::first()?->id ?? 1,
            'updated_by' => User::first()?->id ?? 1,
        ];
    }
}
