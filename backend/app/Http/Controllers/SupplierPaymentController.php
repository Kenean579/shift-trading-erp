<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierPaymentRequest;
use App\Http\Resources\SupplierPaymentResource;
use App\Models\SupplierPayment;
use App\Services\PaymentStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupplierPaymentController extends ApiController
{
    public function __construct(private readonly PaymentStatusService $paymentStatusService) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', SupplierPayment::class);

        $query = SupplierPayment::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(SupplierPaymentResource::collection($items), 'SupplierPayment list retrieved successfully');
    }

    public function store(SupplierPaymentRequest $request): JsonResponse
    {
        $this->authorize('create', SupplierPayment::class);

        $supplierPayment = SupplierPayment::create(array_merge($request->validated(), [
            'created_by' => $request->user()->id,
        ]));
        $this->paymentStatusService->recalculateSupplierInvoiceStatus($supplierPayment->supplierInvoice()->firstOrFail());

        return $this->success(new SupplierPaymentResource($supplierPayment), 'SupplierPayment created successfully', 201);
    }

    public function show(SupplierPayment $supplierPayment): JsonResponse
    {
        $this->authorize('view', $supplierPayment);

        return $this->success(new SupplierPaymentResource($supplierPayment), 'SupplierPayment retrieved successfully');
    }

    public function update(SupplierPaymentRequest $request, SupplierPayment $supplierPayment): JsonResponse
    {
        $this->authorize('update', $supplierPayment);

        $supplierInvoice = $supplierPayment->supplierInvoice()->firstOrFail();
        $supplierPayment->update($request->validated());
        $this->paymentStatusService->recalculateSupplierInvoiceStatus($supplierInvoice->fresh());

        return $this->success(new SupplierPaymentResource($supplierPayment), 'SupplierPayment updated successfully');
    }

    public function destroy(SupplierPayment $supplierPayment): JsonResponse
    {
        $this->authorize('delete', $supplierPayment);

        $supplierInvoice = $supplierPayment->supplierInvoice()->firstOrFail();
        $supplierPayment->delete();
        $this->paymentStatusService->recalculateSupplierInvoiceStatus($supplierInvoice->fresh());

        return $this->success(null, 'SupplierPayment deleted successfully');
    }
}
