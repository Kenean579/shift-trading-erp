<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierInvoiceRequest;
use App\Http\Resources\SupplierInvoiceResource;
use App\Models\SupplierInvoice;
use App\Models\SupplierPayment;
use App\Services\PaymentStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupplierInvoiceController extends ApiController
{
    public function __construct(private readonly PaymentStatusService $paymentStatusService) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', SupplierInvoice::class);

        $query = SupplierInvoice::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(SupplierInvoiceResource::collection($items), 'SupplierInvoice list retrieved successfully');
    }

    public function store(SupplierInvoiceRequest $request): JsonResponse
    {
        $this->authorize('create', SupplierInvoice::class);

        $supplierInvoice = SupplierInvoice::create($request->validated());

        return $this->success(new SupplierInvoiceResource($supplierInvoice), 'SupplierInvoice created successfully', 201);
    }

    public function show(SupplierInvoice $supplierInvoice): JsonResponse
    {
        $this->authorize('view', $supplierInvoice);

        return $this->success(new SupplierInvoiceResource($supplierInvoice), 'SupplierInvoice retrieved successfully');
    }

    public function update(SupplierInvoiceRequest $request, SupplierInvoice $supplierInvoice): JsonResponse
    {
        $this->authorize('update', $supplierInvoice);

        $supplierInvoice->update($request->validated());

        return $this->success(new SupplierInvoiceResource($supplierInvoice), 'SupplierInvoice updated successfully');
    }

    public function destroy(SupplierInvoice $supplierInvoice): JsonResponse
    {
        $this->authorize('delete', $supplierInvoice);

        $supplierInvoice->delete();

        return $this->success(null, 'SupplierInvoice deleted successfully');
    }

    public function recordPayment(Request $request, SupplierInvoice $invoice): JsonResponse
    {
        $this->authorize('update', $invoice);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'payment_date' => 'required|date',
            'reference_number' => 'nullable|string',
        ]);

        $payment = SupplierPayment::create([
            'supplier_invoice_id' => $invoice->id,
            'amount' => $validated['amount'],
            'currency' => $invoice->currency,
            'exchange_rate_to_base' => $invoice->exchange_rate_to_base,
            'payment_date' => $validated['payment_date'],
            'payment_method_id' => $validated['payment_method_id'],
            'reference_number' => $validated['reference_number'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        $this->paymentStatusService->recalculateSupplierInvoiceStatus($invoice->fresh());

        return $this->success($payment, 'Payment recorded successfully', 201);
    }
}
