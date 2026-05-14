<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnitConversionRequest;
use App\Http\Resources\UnitConversionResource;
use App\Models\UnitConversion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UnitConversionController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', UnitConversion::class);

        $query = UnitConversion::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(UnitConversionResource::collection($items), 'UnitConversion list retrieved successfully');
    }

    public function store(UnitConversionRequest $request): JsonResponse
    {
        $this->authorize('create', UnitConversion::class);

        $unitConversion = UnitConversion::create($request->validated());

        return $this->success(new UnitConversionResource($unitConversion), 'UnitConversion created successfully', 201);
    }

    public function show(UnitConversion $unitConversion): JsonResponse
    {
        $this->authorize('view', $unitConversion);

        return $this->success(new UnitConversionResource($unitConversion), 'UnitConversion retrieved successfully');
    }

    public function update(UnitConversionRequest $request, UnitConversion $unitConversion): JsonResponse
    {
        $this->authorize('update', $unitConversion);

        $unitConversion->update($request->validated());

        return $this->success(new UnitConversionResource($unitConversion), 'UnitConversion updated successfully');
    }

    public function destroy(UnitConversion $unitConversion): JsonResponse
    {
        $this->authorize('delete', $unitConversion);

        $unitConversion->delete();

        return $this->success(null, 'UnitConversion deleted successfully');
    }
}
