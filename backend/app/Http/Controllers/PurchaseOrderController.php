<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseOrderRequest;
use App\Http\Resources\PurchaseOrderResource;
use App\Models\PurchaseOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PurchaseOrderController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PurchaseOrder::class);

        $query = PurchaseOrder::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(PurchaseOrderResource::collection($items), 'PurchaseOrder list retrieved successfully');
    }

    public function store(PurchaseOrderRequest $request): JsonResponse
    {
        $this->authorize('create', PurchaseOrder::class);

        $purchaseOrder = \DB::transaction(function () use ($request) {
            $data = $request->validated();
            $items = $data['items'];

            $subtotal = collect($items)->sum(function ($item) {
                return $item['quantity'] * $item['unit_price'];
            });

            $purchaseOrder = PurchaseOrder::create(array_merge($data, [
                'subtotal' => $subtotal,
                'tax_total' => 0,
                'grand_total' => $subtotal,
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]));

            foreach ($items as $item) {
                $purchaseOrder->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_id' => $item['unit_id'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            return $purchaseOrder;
        });

        return $this->success(new PurchaseOrderResource($purchaseOrder), 'PurchaseOrder created successfully', 201);
    }

    public function show(PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('view', $purchaseOrder);

        return $this->success(new PurchaseOrderResource($purchaseOrder), 'PurchaseOrder retrieved successfully');
    }

    public function update(PurchaseOrderRequest $request, PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('update', $purchaseOrder);

        $purchaseOrder->update($request->validated());

        return $this->success(new PurchaseOrderResource($purchaseOrder), 'PurchaseOrder updated successfully');
    }

    public function destroy(PurchaseOrder $purchaseOrder): JsonResponse
    {
        $this->authorize('delete', $purchaseOrder);

        $purchaseOrder->delete();

        return $this->success(null, 'PurchaseOrder deleted successfully');
    }
}
