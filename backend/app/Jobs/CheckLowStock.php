<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\StockItem;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckLowStock implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Define a generic low stock threshold or fetch from settings. Assuming 10 for demonstration.
        $threshold = 10;

        $lowStockItems = StockItem::with(['product', 'warehouse'])
            ->whereRaw('(quantity_on_hand - quantity_reserved) < ?', [$threshold])
            ->get();

        if ($lowStockItems->isEmpty()) {
            return;
        }

        // Find users to notify (e.g., Warehouse Managers)
        $usersToNotify = User::role('Warehouse Manager')->get();

        foreach ($lowStockItems as $item) {
            foreach ($usersToNotify as $user) {
                // In a real application, you might want to prevent duplicate notifications
                // if they haven't restocked yet. This is a basic implementation.
                Notification::create([
                    'user_id' => $user->id,
                    'type' => 'low_stock',
                    'title' => "Low Stock Alert: {$item->product->name}",
                    'body' => "Product {$item->product->name} (SKU: {$item->product->sku}) in warehouse {$item->warehouse->name} has low stock (Available: ".($item->quantity_on_hand - $item->quantity_reserved).').',
                    'data' => [
                        'product_id' => $item->product_id,
                        'warehouse_id' => $item->warehouse_id,
                        'available_quantity' => $item->quantity_on_hand - $item->quantity_reserved,
                    ],
                    'created_at' => now(),
                ]);
            }
        }
    }
}
