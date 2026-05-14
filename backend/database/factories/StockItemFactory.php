<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\Product;
use App\Models\StockItem;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockItemFactory extends Factory
{
    protected $model = StockItem::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'warehouse_id' => Warehouse::factory(),
            'batch_id' => Batch::factory(),
            'quantity_on_hand' => 100,
            'quantity_reserved' => 0,
        ];
    }
}
