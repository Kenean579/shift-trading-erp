<?php

namespace App\Http\Controllers;

use App\Http\Requests\InventoryAdjustmentRequest;
use App\Http\Resources\InventoryAdjustmentResource;
use App\Models\InventoryAdjustment;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class InventoryAdjustmentController extends ApiController
{
    public function __construct(private readonly InventoryService $inventoryService) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', InventoryAdjustment::class);

        $query = InventoryAdjustment::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(InventoryAdjustmentResource::collection($items), 'InventoryAdjustment list retrieved successfully');
    }

    public function store(InventoryAdjustmentRequest $request): JsonResponse
    {
        $this->authorize('create', InventoryAdjustment::class);

        $inventoryAdjustment = \DB::transaction(function () use ($request) {
            $data = $request->validated();
            $items = $data['items'];
            unset($data['items']);

            $inventoryAdjustment = InventoryAdjustment::create(array_merge($data, [
                'created_by' => $request->user()->id,
                'approved_by' => $data['status'] === 'approved'
                    ? ($data['approved_by'] ?? $request->user()->id)
                    : null,
            ]));

            foreach ($items as $item) {
                $adjustmentItem = $inventoryAdjustment->items()->create($item);

                if ($inventoryAdjustment->status === 'approved') {
                    $this->inventoryService->adjust(
                        $adjustmentItem->product_id,
                        $inventoryAdjustment->warehouse_id,
                        $adjustmentItem->batch_id,
                        (float) $adjustmentItem->quantity_change,
                        'adjustment',
                        InventoryAdjustment::class,
                        $inventoryAdjustment->id,
                        $adjustmentItem->unit_id,
                        $adjustmentItem->reason ?? $inventoryAdjustment->reason ?? 'Inventory adjustment'
                    );
                }
            }

            return $inventoryAdjustment->load('items');
        });

        return $this->success(new InventoryAdjustmentResource($inventoryAdjustment), 'InventoryAdjustment created successfully', 201);
    }

    public function show(InventoryAdjustment $inventoryAdjustment): JsonResponse
    {
        $this->authorize('view', $inventoryAdjustment);

        return $this->success(new InventoryAdjustmentResource($inventoryAdjustment), 'InventoryAdjustment retrieved successfully');
    }

    public function update(InventoryAdjustmentRequest $request, InventoryAdjustment $inventoryAdjustment): JsonResponse
    {
        $this->authorize('update', $inventoryAdjustment);

        if ($inventoryAdjustment->status === 'approved') {
            throw ValidationException::withMessages([
                'status' => ['Approved inventory adjustments cannot be edited. Create a new reversing adjustment instead.'],
            ]);
        }

        $updated = \DB::transaction(function () use ($request, $inventoryAdjustment) {
            $data = $request->validated();
            $items = $data['items'];
            unset($data['items']);

            $inventoryAdjustment->update(array_merge($data, [
                'approved_by' => $data['status'] === 'approved'
                    ? ($data['approved_by'] ?? $request->user()->id)
                    : null,
            ]));

            $inventoryAdjustment->items()->delete();

            foreach ($items as $item) {
                $adjustmentItem = $inventoryAdjustment->items()->create($item);

                if ($inventoryAdjustment->status === 'approved') {
                    $this->inventoryService->adjust(
                        $adjustmentItem->product_id,
                        $inventoryAdjustment->warehouse_id,
                        $adjustmentItem->batch_id,
                        (float) $adjustmentItem->quantity_change,
                        'adjustment',
                        InventoryAdjustment::class,
                        $inventoryAdjustment->id,
                        $adjustmentItem->unit_id,
                        $adjustmentItem->reason ?? $inventoryAdjustment->reason ?? 'Inventory adjustment'
                    );
                }
            }

            return $inventoryAdjustment->load('items');
        });

        return $this->success(new InventoryAdjustmentResource($updated), 'InventoryAdjustment updated successfully');
    }

    public function destroy(InventoryAdjustment $inventoryAdjustment): JsonResponse
    {
        $this->authorize('delete', $inventoryAdjustment);

        if ($inventoryAdjustment->status === 'approved') {
            throw ValidationException::withMessages([
                'status' => ['Approved inventory adjustments cannot be deleted because they have already affected stock.'],
            ]);
        }

        $inventoryAdjustment->delete();

        return $this->success(null, 'InventoryAdjustment deleted successfully');
    }
}
