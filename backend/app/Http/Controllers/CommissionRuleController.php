<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommissionRuleRequest;
use App\Http\Resources\CommissionRuleResource;
use App\Models\CommissionRule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommissionRuleController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', CommissionRule::class);

        $query = CommissionRule::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(CommissionRuleResource::collection($items), 'CommissionRule list retrieved successfully');
    }

    public function store(CommissionRuleRequest $request): JsonResponse
    {
        $this->authorize('create', CommissionRule::class);

        $commissionRule = CommissionRule::create($request->validated());

        return $this->success(new CommissionRuleResource($commissionRule), 'CommissionRule created successfully', 201);
    }

    public function show(CommissionRule $commissionRule): JsonResponse
    {
        $this->authorize('view', $commissionRule);

        return $this->success(new CommissionRuleResource($commissionRule), 'CommissionRule retrieved successfully');
    }

    public function update(CommissionRuleRequest $request, CommissionRule $commissionRule): JsonResponse
    {
        $this->authorize('update', $commissionRule);

        $commissionRule->update($request->validated());

        return $this->success(new CommissionRuleResource($commissionRule), 'CommissionRule updated successfully');
    }

    public function destroy(CommissionRule $commissionRule): JsonResponse
    {
        $this->authorize('delete', $commissionRule);

        $commissionRule->delete();

        return $this->success(null, 'CommissionRule deleted successfully');
    }
}
