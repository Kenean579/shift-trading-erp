<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaxRuleRequest;
use App\Http\Resources\TaxRuleResource;
use App\Models\TaxRule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaxRuleController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', TaxRule::class);

        $query = TaxRule::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(TaxRuleResource::collection($items), 'TaxRule list retrieved successfully');
    }

    public function store(TaxRuleRequest $request): JsonResponse
    {
        $this->authorize('create', TaxRule::class);

        $taxRule = TaxRule::create($request->validated());

        return $this->success(new TaxRuleResource($taxRule), 'TaxRule created successfully', 201);
    }

    public function show(TaxRule $taxRule): JsonResponse
    {
        $this->authorize('view', $taxRule);

        return $this->success(new TaxRuleResource($taxRule), 'TaxRule retrieved successfully');
    }

    public function update(TaxRuleRequest $request, TaxRule $taxRule): JsonResponse
    {
        $this->authorize('update', $taxRule);

        $taxRule->update($request->validated());

        return $this->success(new TaxRuleResource($taxRule), 'TaxRule updated successfully');
    }

    public function destroy(TaxRule $taxRule): JsonResponse
    {
        $this->authorize('delete', $taxRule);

        $taxRule->delete();

        return $this->success(null, 'TaxRule deleted successfully');
    }
}
