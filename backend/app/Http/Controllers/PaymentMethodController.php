<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentMethodRequest;
use App\Http\Resources\PaymentMethodResource;
use App\Models\PaymentMethod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentMethodController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PaymentMethod::class);

        $query = PaymentMethod::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(PaymentMethodResource::collection($items), 'PaymentMethod list retrieved successfully');
    }

    public function store(PaymentMethodRequest $request): JsonResponse
    {
        $this->authorize('create', PaymentMethod::class);

        $paymentMethod = PaymentMethod::create($request->validated());

        return $this->success(new PaymentMethodResource($paymentMethod), 'PaymentMethod created successfully', 201);
    }

    public function show(PaymentMethod $paymentMethod): JsonResponse
    {
        $this->authorize('view', $paymentMethod);

        return $this->success(new PaymentMethodResource($paymentMethod), 'PaymentMethod retrieved successfully');
    }

    public function update(PaymentMethodRequest $request, PaymentMethod $paymentMethod): JsonResponse
    {
        $this->authorize('update', $paymentMethod);

        $paymentMethod->update($request->validated());

        return $this->success(new PaymentMethodResource($paymentMethod), 'PaymentMethod updated successfully');
    }

    public function destroy(PaymentMethod $paymentMethod): JsonResponse
    {
        $this->authorize('delete', $paymentMethod);

        $paymentMethod->delete();

        return $this->success(null, 'PaymentMethod deleted successfully');
    }
}
