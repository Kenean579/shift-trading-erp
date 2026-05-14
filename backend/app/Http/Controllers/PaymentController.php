<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use App\Services\PaymentStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends ApiController
{
    public function __construct(private readonly PaymentStatusService $paymentStatusService) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Payment::class);

        $query = Payment::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(PaymentResource::collection($items), 'Payment list retrieved successfully');
    }

    public function store(PaymentRequest $request): JsonResponse
    {
        $this->authorize('create', Payment::class);

        $payment = Payment::create(array_merge($request->validated(), [
            'created_by' => $request->user()->id,
        ]));
        $this->paymentStatusService->recalculateInvoiceStatus($payment->invoice()->firstOrFail());

        return $this->success(new PaymentResource($payment), 'Payment created successfully', 201);
    }

    public function show(Payment $payment): JsonResponse
    {
        $this->authorize('view', $payment);

        return $this->success(new PaymentResource($payment), 'Payment retrieved successfully');
    }

    public function update(PaymentRequest $request, Payment $payment): JsonResponse
    {
        $this->authorize('update', $payment);

        $invoice = $payment->invoice()->firstOrFail();
        $payment->update($request->validated());
        $this->paymentStatusService->recalculateInvoiceStatus($invoice->fresh());

        return $this->success(new PaymentResource($payment), 'Payment updated successfully');
    }

    public function destroy(Payment $payment): JsonResponse
    {
        $this->authorize('delete', $payment);

        $invoice = $payment->invoice()->firstOrFail();
        $payment->delete();
        $this->paymentStatusService->recalculateInvoiceStatus($invoice->fresh());

        return $this->success(null, 'Payment deleted successfully');
    }
}
