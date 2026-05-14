<?php

namespace App\Http\Controllers;

use App\Http\Requests\FolderRequest;
use App\Http\Resources\FolderResource;
use App\Models\Folder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FolderController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Folder::class);

        $query = Folder::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(FolderResource::collection($items), 'Folder list retrieved successfully');
    }

    public function store(FolderRequest $request): JsonResponse
    {
        $this->authorize('create', Folder::class);

        $folder = Folder::create($request->validated());

        return $this->success(new FolderResource($folder), 'Folder created successfully', 201);
    }

    public function show(Folder $folder): JsonResponse
    {
        $this->authorize('view', $folder);

        return $this->success(new FolderResource($folder), 'Folder retrieved successfully');
    }

    public function update(FolderRequest $request, Folder $folder): JsonResponse
    {
        $this->authorize('update', $folder);

        $folder->update($request->validated());

        return $this->success(new FolderResource($folder), 'Folder updated successfully');
    }

    public function destroy(Folder $folder): JsonResponse
    {
        $this->authorize('delete', $folder);

        $folder->delete();

        return $this->success(null, 'Folder deleted successfully');
    }
}
