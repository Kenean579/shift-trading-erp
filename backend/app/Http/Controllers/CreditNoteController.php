<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreditNoteRequest;
use App\Http\Resources\CreditNoteResource;
use App\Models\CreditNote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CreditNoteController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', CreditNote::class);

        $query = CreditNote::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(CreditNoteResource::collection($items), 'CreditNote list retrieved successfully');
    }

    public function store(CreditNoteRequest $request): JsonResponse
    {
        $this->authorize('create', CreditNote::class);

        $creditNote = CreditNote::create($request->validated());

        return $this->success(new CreditNoteResource($creditNote), 'CreditNote created successfully', 201);
    }

    public function show(CreditNote $creditNote): JsonResponse
    {
        $this->authorize('view', $creditNote);

        return $this->success(new CreditNoteResource($creditNote), 'CreditNote retrieved successfully');
    }

    public function update(CreditNoteRequest $request, CreditNote $creditNote): JsonResponse
    {
        $this->authorize('update', $creditNote);

        $creditNote->update($request->validated());

        return $this->success(new CreditNoteResource($creditNote), 'CreditNote updated successfully');
    }

    public function destroy(CreditNote $creditNote): JsonResponse
    {
        $this->authorize('delete', $creditNote);

        $creditNote->delete();

        return $this->success(null, 'CreditNote deleted successfully');
    }
}
