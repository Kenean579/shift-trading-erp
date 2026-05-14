<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierCreditNoteRequest;
use App\Http\Resources\SupplierCreditNoteResource;
use App\Models\SupplierCreditNote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupplierCreditNoteController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', SupplierCreditNote::class);

        $query = SupplierCreditNote::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(SupplierCreditNoteResource::collection($items), 'SupplierCreditNote list retrieved successfully');
    }

    public function store(SupplierCreditNoteRequest $request): JsonResponse
    {
        $this->authorize('create', SupplierCreditNote::class);

        $supplierCreditNote = SupplierCreditNote::create($request->validated());

        return $this->success(new SupplierCreditNoteResource($supplierCreditNote), 'SupplierCreditNote created successfully', 201);
    }

    public function show(SupplierCreditNote $supplierCreditNote): JsonResponse
    {
        $this->authorize('view', $supplierCreditNote);

        return $this->success(new SupplierCreditNoteResource($supplierCreditNote), 'SupplierCreditNote retrieved successfully');
    }

    public function update(SupplierCreditNoteRequest $request, SupplierCreditNote $supplierCreditNote): JsonResponse
    {
        $this->authorize('update', $supplierCreditNote);

        $supplierCreditNote->update($request->validated());

        return $this->success(new SupplierCreditNoteResource($supplierCreditNote), 'SupplierCreditNote updated successfully');
    }

    public function destroy(SupplierCreditNote $supplierCreditNote): JsonResponse
    {
        $this->authorize('delete', $supplierCreditNote);

        $supplierCreditNote->delete();

        return $this->success(null, 'SupplierCreditNote deleted successfully');
    }
}
