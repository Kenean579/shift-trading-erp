<?php

namespace App\Http\Controllers;

use App\Http\Requests\RefundRequest;
use App\Http\Resources\RefundResource;
use App\Models\Refund;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RefundController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Refund::class);

        $query = Refund::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(RefundResource::collection($items), 'Refund list retrieved successfully');
    }

    public function store(RefundRequest $request): JsonResponse
    {
        $this->authorize('create', Refund::class);

        $refund = Refund::create($request->validated());

        return $this->success(new RefundResource($refund), 'Refund created successfully', 201);
    }

    public function show(Refund $refund): JsonResponse
    {
        $this->authorize('view', $refund);

        return $this->success(new RefundResource($refund), 'Refund retrieved successfully');
    }

    public function update(RefundRequest $request, Refund $refund): JsonResponse
    {
        $this->authorize('update', $refund);

        $refund->update($request->validated());

        return $this->success(new RefundResource($refund), 'Refund updated successfully');
    }

    public function destroy(Refund $refund): JsonResponse
    {
        $this->authorize('delete', $refund);

        $refund->delete();

        return $this->success(null, 'Refund deleted successfully');
    }
}
