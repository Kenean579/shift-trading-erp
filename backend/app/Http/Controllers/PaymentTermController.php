<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentTermRequest;
use App\Http\Resources\PaymentTermResource;
use App\Models\PaymentTerm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentTermController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PaymentTerm::class);

        $query = PaymentTerm::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(PaymentTermResource::collection($items), 'PaymentTerm list retrieved successfully');
    }

    public function store(PaymentTermRequest $request): JsonResponse
    {
        $this->authorize('create', PaymentTerm::class);

        $paymentTerm = PaymentTerm::create($request->validated());

        return $this->success(new PaymentTermResource($paymentTerm), 'PaymentTerm created successfully', 201);
    }

    public function show(PaymentTerm $paymentTerm): JsonResponse
    {
        $this->authorize('view', $paymentTerm);

        return $this->success(new PaymentTermResource($paymentTerm), 'PaymentTerm retrieved successfully');
    }

    public function update(PaymentTermRequest $request, PaymentTerm $paymentTerm): JsonResponse
    {
        $this->authorize('update', $paymentTerm);

        $paymentTerm->update($request->validated());

        return $this->success(new PaymentTermResource($paymentTerm), 'PaymentTerm updated successfully');
    }

    public function destroy(PaymentTerm $paymentTerm): JsonResponse
    {
        $this->authorize('delete', $paymentTerm);

        $paymentTerm->delete();

        return $this->success(null, 'PaymentTerm deleted successfully');
    }
}
