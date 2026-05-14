<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Expense;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class FinancialManagementSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $users = User::all();

        // Ensure expense category exists
        $expenseCategory = Category::firstOrCreate(
            ['name' => 'General Expenses'],
            ['type' => 'expense', 'slug' => 'general-expenses', 'is_active' => true]
        );

        // Ensure asset category exists
        $assetCategory = Category::firstOrCreate(
            ['name' => 'Machinery'],
            ['type' => 'asset', 'slug' => 'machinery', 'is_active' => true]
        );

        if ($users->isEmpty()) {
            return;
        }

        // Create 10 Expenses
        for ($i = 0; $i < 10; $i++) {
            Expense::create([
                'description' => $faker->sentence(),
                'amount' => $faker->randomFloat(2, 50, 500),
                'currency' => 'USD',
                'exchange_rate_to_base' => 1.0,
                'expense_date' => $faker->date(),
                'category_id' => $expenseCategory->id,
                'notes' => $faker->sentence(),
                'created_by' => $users->random()->id,
            ]);
        }

        // Create 5 Assets
        for ($i = 0; $i < 5; $i++) {
            $purchaseCost = $faker->randomFloat(2, 1000, 10000);
            Asset::create([
                'name' => $faker->word().' Machine',
                'category_id' => $assetCategory->id,
                'purchase_date' => $faker->date(),
                'purchase_cost' => $purchaseCost,
                'currency' => 'USD',
                'exchange_rate_to_base' => 1.0,
                'useful_life_years' => $faker->numberBetween(3, 10),
                'salvage_value' => $purchaseCost * 0.1, // 10% salvage value
                'current_value' => $purchaseCost,
                'status' => $faker->randomElement(['active', 'active', 'active', 'fully_depreciated']),
                'notes' => $faker->sentence(),
            ]);
        }
    }
}
