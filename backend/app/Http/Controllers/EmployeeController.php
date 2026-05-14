<?php

namespace App\Http\Controllers;

use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmployeeController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Employee::class);

        $query = Employee::query();
        
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->has('employee_type')) {
            $query->where('employee_type', $request->employee_type);
        }

        $query = $this->applyFilters($query, $request);
        $items = $query->get();

        return $this->success(EmployeeResource::collection($items), 'Employee list retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Employee::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'employee_type' => 'required|string',
            'position' => 'nullable|string',
            'monthly_salary' => 'nullable|numeric',
            'daily_rate' => 'nullable|numeric',
            'join_date' => 'nullable|date',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $employee = Employee::create($validated);

        return $this->success(new EmployeeResource($employee), 'Employee created successfully', 201);
    }

    public function show(Employee $employee): JsonResponse
    {
        $this->authorize('view', $employee);
        return $this->success(new EmployeeResource($employee), 'Employee details retrieved');
    }

    public function update(Request $request, Employee $employee): JsonResponse
    {
        $this->authorize('update', $employee);

        $validated = $request->validate([
            'name' => 'string|max:255',
            'phone' => 'nullable|string|max:20',
            'employee_type' => 'string',
            'position' => 'nullable|string',
            'monthly_salary' => 'nullable|numeric',
            'daily_rate' => 'nullable|numeric',
            'join_date' => 'nullable|date',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $employee->update($validated);

        return $this->success(new EmployeeResource($employee), 'Employee updated successfully');
    }

    public function destroy(Employee $employee): JsonResponse
    {
        $this->authorize('delete', $employee);
        $employee->delete();
        return $this->success(null, 'Employee deleted successfully');
    }
}
