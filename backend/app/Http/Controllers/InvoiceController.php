<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\PaymentStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvoiceController extends ApiController
{
    public function __construct(private readonly PaymentStatusService $paymentStatusService) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Invoice::class);

        $query = Invoice::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(InvoiceResource::collection($items), 'Invoice list retrieved successfully');
    }

    public function store(InvoiceRequest $request): JsonResponse
    {
        $this->authorize('create', Invoice::class);

        $invoice = \DB::transaction(function () use ($request) {
            $data = $request->validated();
            $items = $data['items'];

            $subtotal = collect($items)->sum(function ($item) {
                return $item['quantity'] * $item['unit_price'];
            });

            $invoice = Invoice::create(array_merge($data, [
                'subtotal' => $subtotal,
                'tax_total' => 0,
                'grand_total' => $subtotal,
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]));

            foreach ($items as $item) {
                $invoice->items()->create([
                    'product_id' => $item['product_id'],
                    'batch_id' => $item['batch_id'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_id' => $item['unit_id'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            return $invoice;
        });

        return $this->success(new InvoiceResource($invoice), 'Invoice created successfully', 201);
    }

    public function show(Invoice $invoice): JsonResponse
    {
        $this->authorize('view', $invoice);

        return $this->success(new InvoiceResource($invoice), 'Invoice retrieved successfully');
    }

    public function update(InvoiceRequest $request, Invoice $invoice): JsonResponse
    {
        $this->authorize('update', $invoice);

        $invoice->update($request->validated());

        return $this->success(new InvoiceResource($invoice), 'Invoice updated successfully');
    }

    public function destroy(Invoice $invoice): JsonResponse
    {
        $this->authorize('delete', $invoice);

        $invoice->delete();

        return $this->success(null, 'Invoice deleted successfully');
    }

    public function recordPayment(Request $request, Invoice $invoice): JsonResponse
    {
        $this->authorize('update', $invoice);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
            'exchange_rate_to_base' => 'required|numeric',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'payment_date' => 'required|date',
            'reference_number' => 'nullable|string',
        ]);

        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $validated['amount'],
            'currency' => $validated['currency'],
            'exchange_rate_to_base' => $validated['exchange_rate_to_base'],
            'payment_date' => $validated['payment_date'],
            'payment_method_id' => $validated['payment_method_id'],
            'reference_number' => $validated['reference_number'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        $this->paymentStatusService->recalculateInvoiceStatus($invoice->fresh());

        return $this->success($payment, 'Payment recorded successfully', 200);
    }
}
