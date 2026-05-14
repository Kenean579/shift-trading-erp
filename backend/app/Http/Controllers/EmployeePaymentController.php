<?php

namespace App\Http\Controllers;

use App\Http\Resources\EmployeePaymentResource;
use App\Models\EmployeePayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmployeePaymentController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', EmployeePayment::class);

        $query = EmployeePayment::with('employee');
        
        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        $query = $this->applyFilters($query, $request);
        $items = $query->get();

        return $this->success(EmployeePaymentResource::collection($items), 'Employee payments retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', EmployeePayment::class);

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'days_worked' => 'nullable|numeric',
            'work_description' => 'nullable|string',
            'linked_purchase_id' => 'nullable|exists:purchase_orders,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = $request->user()->id;

        $payment = EmployeePayment::create($validated);

        return $this->success(new EmployeePaymentResource($payment), 'Employee payment recorded successfully', 201);
    }

    public function show(EmployeePayment $payment): JsonResponse
    {
        $this->authorize('view', $payment);
        return $this->success(new EmployeePaymentResource($payment->load('employee')), 'Payment details retrieved');
    }

    public function destroy(EmployeePayment $payment): JsonResponse
    {
        $this->authorize('delete', $payment);
        $payment->delete();
        return $this->success(null, 'Payment record deleted successfully');
    }
}
