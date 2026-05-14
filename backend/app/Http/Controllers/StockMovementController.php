<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockMovementRequest;
use App\Http\Resources\StockMovementResource;
use App\Models\StockItem;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockMovementController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', StockMovement::class);

        $query = StockMovement::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(StockMovementResource::collection($items), 'StockMovement list retrieved successfully');
    }

    public function store(StockMovementRequest $request): JsonResponse
    {
        $this->authorize('create', StockMovement::class);

        $stockMovement = \DB::transaction(function () use ($request) {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;
            $data['movement_date'] = now();

            $movement = StockMovement::create($data);

            // Update StockItem
            $stockItem = StockItem::firstOrCreate([
                'product_id' => $data['product_id'],
                'warehouse_id' => $data['warehouse_id'],
                'batch_id' => $data['batch_id'] ?? null,
            ], [
                'quantity_on_hand' => 0,
                'quantity_reserved' => 0,
            ]);

            $stockItem->increment('quantity_on_hand', $data['quantity_change']);

            return $movement;
        });

        return $this->success(new StockMovementResource($stockMovement), 'StockMovement created successfully', 201);
    }

    public function show(StockMovement $stockMovement): JsonResponse
    {
        $this->authorize('view', $stockMovement);

        return $this->success(new StockMovementResource($stockMovement), 'StockMovement retrieved successfully');
    }

    public function update(StockMovementRequest $request, StockMovement $stockMovement): JsonResponse
    {
        $this->authorize('update', $stockMovement);

        $stockMovement->update($request->validated());

        return $this->success(new StockMovementResource($stockMovement), 'StockMovement updated successfully');
    }

    public function destroy(StockMovement $stockMovement): JsonResponse
    {
        $this->authorize('delete', $stockMovement);

        $stockMovement->delete();

        return $this->success(null, 'StockMovement deleted successfully');
    }
}
