<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalesReturnRequest;
use App\Http\Resources\SalesReturnResource;
use App\Models\SalesReturn;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalesReturnController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', SalesReturn::class);

        $query = SalesReturn::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(SalesReturnResource::collection($items), 'SalesReturn list retrieved successfully');
    }

    public function store(SalesReturnRequest $request): JsonResponse
    {
        $this->authorize('create', SalesReturn::class);

        $salesReturn = SalesReturn::create($request->validated());

        return $this->success(new SalesReturnResource($salesReturn), 'SalesReturn created successfully', 201);
    }

    public function show(SalesReturn $salesReturn): JsonResponse
    {
        $this->authorize('view', $salesReturn);

        return $this->success(new SalesReturnResource($salesReturn), 'SalesReturn retrieved successfully');
    }

    public function update(SalesReturnRequest $request, SalesReturn $salesReturn): JsonResponse
    {
        $this->authorize('update', $salesReturn);

        $salesReturn->update($request->validated());

        return $this->success(new SalesReturnResource($salesReturn), 'SalesReturn updated successfully');
    }

    public function destroy(SalesReturn $salesReturn): JsonResponse
    {
        $this->authorize('delete', $salesReturn);

        $salesReturn->delete();

        return $this->success(null, 'SalesReturn deleted successfully');
    }
}
