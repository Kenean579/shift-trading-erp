<?php

namespace App\Http\Controllers;

use App\Http\Requests\GoodsReceiptRequest;
use App\Http\Resources\GoodsReceiptResource;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptItem;
use App\Models\PurchaseOrderItem;
use App\Models\StockItem;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class GoodsReceiptController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', GoodsReceipt::class);

        $query = GoodsReceipt::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(GoodsReceiptResource::collection($items), 'GoodsReceipt list retrieved successfully');
    }

    public function store(GoodsReceiptRequest $request): JsonResponse
    {
        $this->authorize('create', GoodsReceipt::class);

        $goodsReceipt = \DB::transaction(function () use ($request) {
            $data = $request->validated();
            $items = $data['items'];
            unset($data['items']);

            $goodsReceipt = GoodsReceipt::create(array_merge($data, [
                'created_by' => $request->user()->id,
            ]));

            $this->applyReceiptItems($goodsReceipt, $items, $request->user()->id);

            return $goodsReceipt;
        });

        return $this->success(new GoodsReceiptResource($goodsReceipt), 'GoodsReceipt created successfully', 201);
    }

    public function show(GoodsReceipt $goodsReceipt): JsonResponse
    {
        $this->authorize('view', $goodsReceipt);

        return $this->success(new GoodsReceiptResource($goodsReceipt), 'GoodsReceipt retrieved successfully');
    }

    public function update(GoodsReceiptRequest $request, GoodsReceipt $goodsReceipt): JsonResponse
    {
        $this->authorize('update', $goodsReceipt);

        $goodsReceipt = \DB::transaction(function () use ($request, $goodsReceipt) {
            $data = $request->validated();
            $items = $data['items'];
            unset($data['items']);

            $goodsReceipt->load('items');
            $this->reverseReceiptItems($goodsReceipt);

            $goodsReceipt->update($data);
            $goodsReceipt->items()->delete();

            $this->applyReceiptItems($goodsReceipt->fresh(), $items, $request->user()->id);

            return $goodsReceipt->fresh()->load('items');
        });

        return $this->success(new GoodsReceiptResource($goodsReceipt), 'GoodsReceipt updated successfully');
    }

    public function destroy(GoodsReceipt $goodsReceipt): JsonResponse
    {
        $this->authorize('delete', $goodsReceipt);

        \DB::transaction(function () use ($goodsReceipt) {
            $goodsReceipt->load('items');
            $this->reverseReceiptItems($goodsReceipt);
            $goodsReceipt->delete();
        });

        return $this->success(null, 'GoodsReceipt deleted successfully');
    }

    private function applyReceiptItems(GoodsReceipt $goodsReceipt, array $items, int $userId): void
    {
        foreach ($items as $item) {
            $goodsReceipt->items()->create($item);

            if (! empty($item['purchase_order_item_id'])) {
                $poItem = PurchaseOrderItem::find($item['purchase_order_item_id']);
                if ($poItem) {
                    $poItem->increment('received_quantity', $item['quantity_received']);
                }
            }

            $stockItem = StockItem::firstOrCreate(
                [
                    'warehouse_id' => $goodsReceipt->warehouse_id,
                    'product_id' => $item['product_id'],
                    'batch_id' => $item['batch_id'],
                ],
                [
                    'quantity_on_hand' => 0,
                    'quantity_reserved' => 0,
                ]
            );
            $stockItem->increment('quantity_on_hand', $item['quantity_received']);

            StockMovement::create([
                'product_id' => $item['product_id'],
                'warehouse_id' => $goodsReceipt->warehouse_id,
                'batch_id' => $item['batch_id'],
                'movement_type' => 'purchase',
                'quantity_change' => $item['quantity_received'],
                'unit_id' => $item['unit_id'],
                'reference_type' => 'GoodsReceipt',
                'reference_id' => $goodsReceipt->id,
                'notes' => 'Received via '.$goodsReceipt->receipt_number,
                'created_by' => $userId,
            ]);
        }

        $this->refreshPurchaseOrderStatus($goodsReceipt->fresh());
    }

    private function reverseReceiptItems(GoodsReceipt $goodsReceipt): void
    {
        foreach ($goodsReceipt->items as $item) {
            if (! empty($item->purchase_order_item_id)) {
                $poItem = PurchaseOrderItem::find($item->purchase_order_item_id);
                if ($poItem) {
                    $poItem->decrement('received_quantity', $item->quantity_received);
                }
            }

            $stockItem = StockItem::where('warehouse_id', $goodsReceipt->warehouse_id)
                ->where('product_id', $item->product_id)
                ->where('batch_id', $item->batch_id)
                ->lockForUpdate()
                ->first();

            if (! $stockItem || (float) $stockItem->quantity_on_hand < (float) $item->quantity_received) {
                throw ValidationException::withMessages([
                    'stock' => ['Cannot reverse goods receipt because downstream stock has already been consumed.'],
                ]);
            }

            $stockItem->decrement('quantity_on_hand', $item->quantity_received);

            StockMovement::where('reference_type', 'GoodsReceipt')
                ->where('reference_id', $goodsReceipt->id)
                ->where('product_id', $item->product_id)
                ->where('batch_id', $item->batch_id)
                ->where('quantity_change', $item->quantity_received)
                ->delete();
        }

        $this->refreshPurchaseOrderStatus($goodsReceipt);
    }

    private function refreshPurchaseOrderStatus(GoodsReceipt $goodsReceipt): void
    {
        if (! $goodsReceipt->purchase_order_id || ! $goodsReceipt->purchaseOrder) {
            return;
        }

        $po = $goodsReceipt->purchaseOrder->fresh('items');
        $anyReceived = $po->items->contains(fn ($item) => (float) $item->received_quantity > 0);
        $allReceived = $po->items->every(fn ($item) => (float) $item->received_quantity >= (float) $item->quantity);

        $po->update([
            'status' => $allReceived ? 'received' : ($anyReceived ? 'partially_received' : 'sent'),
        ]);
    }
}
