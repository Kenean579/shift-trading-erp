<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttributeDefinitionRequest;
use App\Http\Resources\AttributeDefinitionResource;
use App\Models\AttributeDefinition;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttributeDefinitionController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', AttributeDefinition::class);

        $query = AttributeDefinition::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(AttributeDefinitionResource::collection($items), 'AttributeDefinition list retrieved successfully');
    }

    public function store(AttributeDefinitionRequest $request): JsonResponse
    {
        $this->authorize('create', AttributeDefinition::class);

        $attributeDefinition = AttributeDefinition::create($request->validated());

        return $this->success(new AttributeDefinitionResource($attributeDefinition), 'AttributeDefinition created successfully', 201);
    }

    public function show(AttributeDefinition $attributeDefinition): JsonResponse
    {
        $this->authorize('view', $attributeDefinition);

        return $this->success(new AttributeDefinitionResource($attributeDefinition), 'AttributeDefinition retrieved successfully');
    }

    public function update(AttributeDefinitionRequest $request, AttributeDefinition $attributeDefinition): JsonResponse
    {
        $this->authorize('update', $attributeDefinition);

        $attributeDefinition->update($request->validated());

        return $this->success(new AttributeDefinitionResource($attributeDefinition), 'AttributeDefinition updated successfully');
    }

    public function destroy(AttributeDefinition $attributeDefinition): JsonResponse
    {
        $this->authorize('delete', $attributeDefinition);

        $attributeDefinition->delete();

        return $this->success(null, 'AttributeDefinition deleted successfully');
    }
}
