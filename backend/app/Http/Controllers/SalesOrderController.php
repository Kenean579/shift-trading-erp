<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalesOrderRequest;
use App\Http\Resources\SalesOrderResource;
use App\Models\Invoice;
use App\Models\SalesOrder;
use App\Models\SalesOrderStatus;
use App\Models\StockItem;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SalesOrderController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', SalesOrder::class);

        $query = SalesOrder::query();
        
        if ($request->has('include')) {
            $includes = explode(',', $request->query('include'));
            $query->with($includes);
        }

        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(SalesOrderResource::collection($items), 'SalesOrder list retrieved successfully');
    }

    public function store(SalesOrderRequest $request): JsonResponse
    {
        $this->authorize('create', SalesOrder::class);

        $salesOrder = \DB::transaction(function () use ($request) {
            $data = $request->validated();
            $items = $data['items'];

            $subtotal = collect($items)->sum(function ($item) {
                return $item['quantity'] * $item['unit_price'];
            });

            $salesOrder = SalesOrder::create(array_merge($data, [
                'subtotal' => $subtotal,
                'tax_total' => 0,
                'grand_total' => $subtotal,
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]));

            foreach ($items as $item) {
                $salesOrder->items()->create([
                    'product_id' => $item['product_id'],
                    'batch_id' => $item['batch_id'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_id' => $item['unit_id'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            return $salesOrder;
        });

        return $this->success(new SalesOrderResource($salesOrder), 'SalesOrder created successfully', 201);
    }

    public function show(SalesOrder $salesOrder): JsonResponse
    {
        $this->authorize('view', $salesOrder);

        return $this->success(new SalesOrderResource($salesOrder), 'SalesOrder retrieved successfully');
    }

    public function update(SalesOrderRequest $request, SalesOrder $salesOrder): JsonResponse
    {
        $this->authorize('update', $salesOrder);

        $salesOrder->update($request->validated());

        return $this->success(new SalesOrderResource($salesOrder), 'SalesOrder updated successfully');
    }

    public function destroy(SalesOrder $salesOrder): JsonResponse
    {
        $this->authorize('delete', $salesOrder);

        $salesOrder->delete();

        return $this->success(null, 'SalesOrder deleted successfully');
    }

    public function convertToInvoice(Request $request, SalesOrder $order): JsonResponse
    {
        $this->authorize('update', $order);

        $invoice = \DB::transaction(function () use ($request, $order) {
            $order->loadMissing('items');

            foreach ($order->items as $item) {
                $stockItem = StockItem::where('product_id', $item->product_id)
                    ->where('batch_id', $item->batch_id)
                    ->where('quantity_on_hand', '>=', $item->quantity)
                    ->lockForUpdate()
                    ->first();

                if (! $stockItem) {
                    throw ValidationException::withMessages([
                        'stock' => ["Insufficient stock for product {$item->product_id} batch {$item->batch_id}."],
                    ]);
                }
            }

            $invoice = Invoice::create([
                'invoice_number' => 'INV-'.strtoupper(\Str::random(8)),
                'order_id' => $order->id,
                'customer_id' => $order->customer_id,
                'issue_date' => now(),
                'due_date' => now()->addDays(30),
                'currency' => $order->currency,
                'exchange_rate_to_base' => $order->exchange_rate_to_base,
                'subtotal' => $order->items->sum('line_total'),
                'tax_total' => 0,
                'grand_total' => $order->items->sum('line_total'),
                'status' => 'unpaid',
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]);

            foreach ($order->items as $item) {
                $stockItem = StockItem::where('product_id', $item->product_id)
                    ->where('batch_id', $item->batch_id)
                    ->where('quantity_on_hand', '>=', $item->quantity)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Create invoice item
                $invoice->items()->create([
                    'product_id' => $item->product_id,
                    'batch_id' => $item->batch_id,
                    'quantity' => $item->quantity,
                    'unit_id' => $item->unit_id,
                    'unit_price' => $item->unit_price,
                    'discount' => $item->discount ?? 0,
                    'tax_amount' => $item->tax_amount ?? 0,
                    'line_total' => $item->line_total,
                    'original_order_item_id' => $item->id,
                ]);

                // Decrement stock
                $stockItem->decrement('quantity_on_hand', $item->quantity);

                // Record Stock Movement
                StockMovement::create([
                    'product_id' => $item->product_id,
                    'warehouse_id' => $stockItem->warehouse_id,
                    'batch_id' => $item->batch_id,
                    'movement_type' => 'sale',
                    'quantity_change' => -$item->quantity,
                    'unit_id' => $item->unit_id,
                    'reference_type' => 'Invoice',
                    'reference_id' => $invoice->id,
                    'notes' => 'Sold via '.$invoice->invoice_number,
                    'created_by' => $request->user()->id,
                ]);
            }

            $invoicedStatusId = SalesOrderStatus::query()
                ->whereRaw('LOWER(name) = ?', ['invoiced'])
                ->value('id');

            if ($invoicedStatusId) {
                $order->update(['status_id' => $invoicedStatusId]);
            }

            return $invoice;
        });

        return $this->success($invoice, 'Order converted to invoice', 201);
    }

    public function updateStatus(Request $request, SalesOrder $order): JsonResponse
    {
        $this->authorize('update', $order);

        $validated = $request->validate([
            'status_id' => 'required|exists:sales_order_statuses,id',
        ]);

        $order->update($validated);

        return $this->success($order, 'Status updated');
    }
}
