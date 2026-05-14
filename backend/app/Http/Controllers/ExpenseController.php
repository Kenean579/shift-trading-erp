<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Models\Expense;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExpenseController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Expense::class);

        $query = Expense::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(ExpenseResource::collection($items), 'Expense list retrieved successfully');
    }

    public function store(ExpenseRequest $request): JsonResponse
    {
        $this->authorize('create', Expense::class);

        $expense = Expense::create($request->validated());

        return $this->success(new ExpenseResource($expense), 'Expense created successfully', 201);
    }

    public function show(Expense $expense): JsonResponse
    {
        $this->authorize('view', $expense);

        return $this->success(new ExpenseResource($expense), 'Expense retrieved successfully');
    }

    public function update(ExpenseRequest $request, Expense $expense): JsonResponse
    {
        $this->authorize('update', $expense);

        $expense->update($request->validated());

        return $this->success(new ExpenseResource($expense), 'Expense updated successfully');
    }

    public function destroy(Expense $expense): JsonResponse
    {
        $this->authorize('delete', $expense);

        $expense->delete();

        return $this->success(null, 'Expense deleted successfully');
    }
}
