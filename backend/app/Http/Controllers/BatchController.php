<?php

namespace App\Http\Controllers;

use App\Http\Requests\BatchRequest;
use App\Http\Resources\BatchResource;
use App\Models\Batch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BatchController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Batch::class);

        $query = Batch::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(BatchResource::collection($items), 'Batch list retrieved successfully');
    }

    public function store(BatchRequest $request): JsonResponse
    {
        $this->authorize('create', Batch::class);

        $batch = Batch::create($request->validated());

        return $this->success(new BatchResource($batch), 'Batch created successfully', 201);
    }

    public function show(Batch $batch): JsonResponse
    {
        $this->authorize('view', $batch);

        return $this->success(new BatchResource($batch), 'Batch retrieved successfully');
    }

    public function update(BatchRequest $request, Batch $batch): JsonResponse
    {
        $this->authorize('update', $batch);

        $batch->update($request->validated());

        return $this->success(new BatchResource($batch), 'Batch updated successfully');
    }

    public function destroy(Batch $batch): JsonResponse
    {
        $this->authorize('delete', $batch);

        $batch->delete();

        return $this->success(null, 'Batch deleted successfully');
    }
}
