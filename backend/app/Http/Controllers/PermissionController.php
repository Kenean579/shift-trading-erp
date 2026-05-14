<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermissionRequest;
use App\Http\Resources\PermissionResource;
use App\Models\Permission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PermissionController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Permission::class);

        $query = Permission::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(PermissionResource::collection($items), 'Permission list retrieved successfully');
    }

    public function store(PermissionRequest $request): JsonResponse
    {
        $this->authorize('create', Permission::class);

        $permission = Permission::create($request->validated());

        return $this->success(new PermissionResource($permission), 'Permission created successfully', 201);
    }

    public function show(Permission $permission): JsonResponse
    {
        $this->authorize('view', $permission);

        return $this->success(new PermissionResource($permission), 'Permission retrieved successfully');
    }

    public function update(PermissionRequest $request, Permission $permission): JsonResponse
    {
        $this->authorize('update', $permission);

        $permission->update($request->validated());

        return $this->success(new PermissionResource($permission), 'Permission updated successfully');
    }

    public function destroy(Permission $permission): JsonResponse
    {
        $this->authorize('delete', $permission);

        $permission->delete();

        return $this->success(null, 'Permission deleted successfully');
    }
}
