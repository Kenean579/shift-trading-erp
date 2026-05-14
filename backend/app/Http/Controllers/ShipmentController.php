<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShipmentRequest;
use App\Http\Resources\ShipmentResource;
use App\Models\Shipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShipmentController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Shipment::class);

        $query = Shipment::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(ShipmentResource::collection($items), 'Shipment list retrieved successfully');
    }

    public function store(ShipmentRequest $request): JsonResponse
    {
        $this->authorize('create', Shipment::class);

        $shipment = Shipment::create($request->validated());

        return $this->success(new ShipmentResource($shipment), 'Shipment created successfully', 201);
    }

    public function show(Shipment $shipment): JsonResponse
    {
        $this->authorize('view', $shipment);

        return $this->success(new ShipmentResource($shipment), 'Shipment retrieved successfully');
    }

    public function update(ShipmentRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('update', $shipment);

        $shipment->update($request->validated());

        return $this->success(new ShipmentResource($shipment), 'Shipment updated successfully');
    }

    public function destroy(Shipment $shipment): JsonResponse
    {
        $this->authorize('delete', $shipment);

        $shipment->delete();

        return $this->success(null, 'Shipment deleted successfully');
    }
}
