<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockItemRequest;
use App\Http\Resources\StockItemResource;
use App\Models\StockItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockItemController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', StockItem::class);

        $query = StockItem::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(StockItemResource::collection($items), 'StockItem list retrieved successfully');
    }

    public function store(StockItemRequest $request): JsonResponse
    {
        $this->authorize('create', StockItem::class);

        $stockItem = StockItem::create($request->validated());

        return $this->success(new StockItemResource($stockItem), 'StockItem created successfully', 201);
    }

    public function show(StockItem $stockItem): JsonResponse
    {
        $this->authorize('view', $stockItem);

        return $this->success(new StockItemResource($stockItem), 'StockItem retrieved successfully');
    }

    public function update(StockItemRequest $request, StockItem $stockItem): JsonResponse
    {
        $this->authorize('update', $stockItem);

        $stockItem->update($request->validated());

        return $this->success(new StockItemResource($stockItem), 'StockItem updated successfully');
    }

    public function destroy(StockItem $stockItem): JsonResponse
    {
        $this->authorize('delete', $stockItem);

        $stockItem->delete();

        return $this->success(null, 'StockItem deleted successfully');
    }
}
