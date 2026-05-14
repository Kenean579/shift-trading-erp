<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssetRequest;
use App\Http\Resources\AssetResource;
use App\Models\Asset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssetController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Asset::class);

        $query = Asset::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(AssetResource::collection($items), 'Asset list retrieved successfully');
    }

    public function store(AssetRequest $request): JsonResponse
    {
        $this->authorize('create', Asset::class);

        $asset = Asset::create($request->validated());

        return $this->success(new AssetResource($asset), 'Asset created successfully', 201);
    }

    public function show(Asset $asset): JsonResponse
    {
        $this->authorize('view', $asset);

        return $this->success(new AssetResource($asset), 'Asset retrieved successfully');
    }

    public function update(AssetRequest $request, Asset $asset): JsonResponse
    {
        $this->authorize('update', $asset);

        $asset->update($request->validated());

        return $this->success(new AssetResource($asset), 'Asset updated successfully');
    }

    public function destroy(Asset $asset): JsonResponse
    {
        $this->authorize('delete', $asset);

        $asset->delete();

        return $this->success(null, 'Asset deleted successfully');
    }
}
