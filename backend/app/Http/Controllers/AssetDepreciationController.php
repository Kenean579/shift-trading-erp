<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssetDepreciationRequest;
use App\Http\Resources\AssetDepreciationResource;
use App\Models\AssetDepreciation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssetDepreciationController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', AssetDepreciation::class);

        $query = AssetDepreciation::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(AssetDepreciationResource::collection($items), 'AssetDepreciation list retrieved successfully');
    }

    public function store(AssetDepreciationRequest $request): JsonResponse
    {
        $this->authorize('create', AssetDepreciation::class);

        $assetDepreciation = AssetDepreciation::create($request->validated());

        return $this->success(new AssetDepreciationResource($assetDepreciation), 'AssetDepreciation created successfully', 201);
    }

    public function show(AssetDepreciation $assetDepreciation): JsonResponse
    {
        $this->authorize('view', $assetDepreciation);

        return $this->success(new AssetDepreciationResource($assetDepreciation), 'AssetDepreciation retrieved successfully');
    }

    public function update(AssetDepreciationRequest $request, AssetDepreciation $assetDepreciation): JsonResponse
    {
        $this->authorize('update', $assetDepreciation);

        $assetDepreciation->update($request->validated());

        return $this->success(new AssetDepreciationResource($assetDepreciation), 'AssetDepreciation updated successfully');
    }

    public function destroy(AssetDepreciation $assetDepreciation): JsonResponse
    {
        $this->authorize('delete', $assetDepreciation);

        $assetDepreciation->delete();

        return $this->success(null, 'AssetDepreciation deleted successfully');
    }
}
