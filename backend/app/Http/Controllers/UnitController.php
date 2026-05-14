<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnitRequest;
use App\Http\Resources\UnitResource;
use App\Models\Unit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UnitController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Unit::class);

        $query = Unit::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(UnitResource::collection($items), 'Unit list retrieved successfully');
    }

    public function store(UnitRequest $request): JsonResponse
    {
        $this->authorize('create', Unit::class);

        $unit = Unit::create($request->validated());

        return $this->success(new UnitResource($unit), 'Unit created successfully', 201);
    }

    public function show(Unit $unit): JsonResponse
    {
        $this->authorize('view', $unit);

        return $this->success(new UnitResource($unit), 'Unit retrieved successfully');
    }

    public function update(UnitRequest $request, Unit $unit): JsonResponse
    {
        $this->authorize('update', $unit);

        $unit->update($request->validated());

        return $this->success(new UnitResource($unit), 'Unit updated successfully');
    }

    public function destroy(Unit $unit): JsonResponse
    {
        $this->authorize('delete', $unit);

        $unit->delete();

        return $this->success(null, 'Unit deleted successfully');
    }
}
