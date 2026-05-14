<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\StockItem;
use Illuminate\Database\Seeder;

class StockItemsSeeder extends Seeder
{
    public function run(): void
    {
        $main = Warehouse::where('name', 'Main Silo – Addis')->first();
        $trans = Warehouse::where('name', 'Transit Warehouse')->first();
        $port = Warehouse::where('name', 'Port Shed – Djibouti')->first();

        $batchTeff = Batch::where('batch_number', 'TEF-2025-001')->first();
        $batchMaize = Batch::where('batch_number', 'MAI-2025-001')->first();
        $batchWheat = Batch::where('batch_number', 'WHT-2025-001')->first();

        if ($main && $batchTeff) $this->setStock('App\\Models\\Batch', $batchTeff->id, $main->id, 50000.000);
        if ($trans && $batchTeff) $this->setStock('App\\Models\\Batch', $batchTeff->id, $trans->id, 20000.000);
        if ($port && $batchTeff) $this->setStock('App\\Models\\Batch', $batchTeff->id, $port->id, 10000.000);

        if ($main && $batchMaize) $this->setStock('App\\Models\\Batch', $batchMaize->id, $main->id, 100000.000);
        if ($trans && $batchMaize) $this->setStock('App\\Models\\Batch', $batchMaize->id, $trans->id, 30000.000);

        if ($main && $batchWheat) $this->setStock('App\\Models\\Batch', $batchWheat->id, $main->id, 75000.000);
        if ($port && $batchWheat) $this->setStock('App\\Models\\Batch', $batchWheat->id, $port->id, 15000.000);
    }

    private function setStock($itemType, $itemId, $warehouseId, $qty)
    {
        StockItem::updateOrCreate(
            [
                'warehouse_id' => $warehouseId,
                'item_type' => $itemType,
                'item_id' => $itemId,
            ],
            [
                'quantity' => $qty,
            ]
        );
    }
}
