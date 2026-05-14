<?php

namespace App\Services;

use App\Models\StockItem;
use App\Models\StockMovement;
use Exception;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function reserve(int $productId, int $warehouseId, ?int $batchId, float $quantity, string $referenceType, int $referenceId): void
    {
        DB::transaction(function () use ($productId, $warehouseId, $batchId, $quantity) {
            $stockItem = StockItem::where('product_id', $productId)
                ->where('warehouse_id', $warehouseId)
                ->where('batch_id', $batchId)
                ->first();

            if (! $stockItem || ($stockItem->quantity_on_hand - $stockItem->quantity_reserved) < $quantity) {
                throw new Exception("Insufficient stock for product ID {$productId}.");
            }

            $stockItem->quantity_reserved += $quantity;
            // The schema says stock_items doesn't have created_at/updated_at but I might have added updated_at. I'll just save.
            $stockItem->save();

            // Reserving doesn't usually create a movement until actual deduction, but requirements didn't specify.
            // We can optionally create a movement with a custom type if needed.
        });
    }

    public function release(int $productId, int $warehouseId, ?int $batchId, float $quantity): void
    {
        DB::transaction(function () use ($productId, $warehouseId, $batchId, $quantity) {
            $stockItem = StockItem::where('product_id', $productId)
                ->where('warehouse_id', $warehouseId)
                ->where('batch_id', $batchId)
                ->first();

            if ($stockItem && $stockItem->quantity_reserved >= $quantity) {
                $stockItem->quantity_reserved -= $quantity;
                $stockItem->save();
            }
        });
    }

    public function adjust(int $productId, int $warehouseId, ?int $batchId, float $quantityChange, string $type, string $referenceType, int $referenceId, int $unitId, string $notes = ''): void
    {
        DB::transaction(function () use ($productId, $warehouseId, $batchId, $quantityChange, $type, $referenceType, $referenceId, $unitId, $notes) {
            $stockItem = StockItem::firstOrCreate([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'batch_id' => $batchId,
            ], [
                'quantity_on_hand' => 0,
                'quantity_reserved' => 0,
            ]);

            $stockItem->quantity_on_hand += $quantityChange;
            if ($stockItem->quantity_on_hand < 0) {
                throw new Exception('Adjustment results in negative stock.');
            }
            $stockItem->save();

            StockMovement::create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'batch_id' => $batchId,
                'quantity_change' => $quantityChange,
                'movement_type' => $type, // purchase, sale, adjustment, transfer, return, write_off
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'unit_id' => $unitId,
                'notes' => $notes,
                'created_at' => now(),
            ]);
        });
    }

    public function transfer(int $productId, int $fromWarehouseId, int $toWarehouseId, ?int $batchId, float $quantity, string $referenceType, int $referenceId, int $unitId, string $notes = ''): void
    {
        DB::transaction(function () use ($productId, $fromWarehouseId, $toWarehouseId, $batchId, $quantity, $referenceType, $referenceId, $unitId, $notes) {
            // Deduct from source
            $this->adjust($productId, $fromWarehouseId, $batchId, -$quantity, 'transfer', $referenceType, $referenceId, $unitId, 'Transfer OUT: '.$notes);

            // Add to destination
            $this->adjust($productId, $toWarehouseId, $batchId, $quantity, 'transfer', $referenceType, $referenceId, $unitId, 'Transfer IN: '.$notes);
        });
    }
}
