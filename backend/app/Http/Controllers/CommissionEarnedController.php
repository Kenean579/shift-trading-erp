<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommissionEarnedRequest;
use App\Http\Resources\CommissionEarnedResource;
use App\Models\CommissionEarned;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommissionEarnedController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', CommissionEarned::class);

        $query = CommissionEarned::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(CommissionEarnedResource::collection($items), 'CommissionEarned list retrieved successfully');
    }

    public function store(CommissionEarnedRequest $request): JsonResponse
    {
        $this->authorize('create', CommissionEarned::class);

        $commissionEarned = CommissionEarned::create($request->validated());

        return $this->success(new CommissionEarnedResource($commissionEarned), 'CommissionEarned created successfully', 201);
    }

    public function show(CommissionEarned $commissionEarned): JsonResponse
    {
        $this->authorize('view', $commissionEarned);

        return $this->success(new CommissionEarnedResource($commissionEarned), 'CommissionEarned retrieved successfully');
    }

    public function update(CommissionEarnedRequest $request, CommissionEarned $commissionEarned): JsonResponse
    {
        $this->authorize('update', $commissionEarned);

        $commissionEarned->update($request->validated());

        return $this->success(new CommissionEarnedResource($commissionEarned), 'CommissionEarned updated successfully');
    }

    public function destroy(CommissionEarned $commissionEarned): JsonResponse
    {
        $this->authorize('delete', $commissionEarned);

        $commissionEarned->delete();

        return $this->success(null, 'CommissionEarned deleted successfully');
    }
}
