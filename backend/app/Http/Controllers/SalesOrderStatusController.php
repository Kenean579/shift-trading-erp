<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalesOrderStatusRequest;
use App\Http\Resources\SalesOrderStatusResource;
use App\Models\SalesOrderStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalesOrderStatusController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', SalesOrderStatus::class);

        $query = SalesOrderStatus::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(SalesOrderStatusResource::collection($items), 'SalesOrderStatus list retrieved successfully');
    }

    public function store(SalesOrderStatusRequest $request): JsonResponse
    {
        $this->authorize('create', SalesOrderStatus::class);

        $salesOrderStatus = SalesOrderStatus::create($request->validated());

        return $this->success(new SalesOrderStatusResource($salesOrderStatus), 'SalesOrderStatus created successfully', 201);
    }

    public function show(SalesOrderStatus $salesOrderStatus): JsonResponse
    {
        $this->authorize('view', $salesOrderStatus);

        return $this->success(new SalesOrderStatusResource($salesOrderStatus), 'SalesOrderStatus retrieved successfully');
    }

    public function update(SalesOrderStatusRequest $request, SalesOrderStatus $salesOrderStatus): JsonResponse
    {
        $this->authorize('update', $salesOrderStatus);

        $salesOrderStatus->update($request->validated());

        return $this->success(new SalesOrderStatusResource($salesOrderStatus), 'SalesOrderStatus updated successfully');
    }

    public function destroy(SalesOrderStatus $salesOrderStatus): JsonResponse
    {
        $this->authorize('delete', $salesOrderStatus);

        $salesOrderStatus->delete();

        return $this->success(null, 'SalesOrderStatus deleted successfully');
    }
}
