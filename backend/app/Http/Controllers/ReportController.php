<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\StockItem;
use App\Models\SupplierInvoice;
use App\Models\TransactionTax;
use App\Services\ProfitCalculationService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends ApiController
{
    protected ProfitCalculationService $profitService;

    public function __construct(ProfitCalculationService $profitService)
    {
        $this->profitService = $profitService;
    }

    /**
     * Profit & Loss report
     */
    public function profitLoss(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Invoice::class);
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $data = $this->profitService->getOverallProfit($startDate, $endDate);

        return $this->success($data, 'Profit & Loss report generated');
    }

    /**
     * Cash flow report
     */
    public function cashFlow(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Invoice::class);

        [$startDate, $endDate] = $this->resolveDateRange($request);

        $paymentInflows = PaymentReportRow::fromQuery(
            DB::table('payments')
                ->selectRaw('payment_date as report_date, SUM(amount * exchange_rate_to_base) as amount')
                ->whereBetween('payment_date', [$startDate, $endDate])
                ->groupBy('payment_date')
                ->orderBy('payment_date')
                ->get()
        );

        $supplierOutflows = PaymentReportRow::fromQuery(
            DB::table('supplier_payments')
                ->selectRaw('payment_date as report_date, SUM(amount * exchange_rate_to_base) as amount')
                ->whereBetween('payment_date', [$startDate, $endDate])
                ->groupBy('payment_date')
                ->orderBy('payment_date')
                ->get()
        );

        $expenseOutflows = PaymentReportRow::fromQuery(
            DB::table('expenses')
                ->selectRaw('expense_date as report_date, SUM(amount * exchange_rate_to_base) as amount')
                ->whereBetween('expense_date', [$startDate, $endDate])
                ->groupBy('expense_date')
                ->orderBy('expense_date')
                ->get()
        );

        $shippingOutflows = PaymentReportRow::fromQuery(
            DB::table('shipping_costs')
                ->selectRaw('cost_date as report_date, SUM(amount * COALESCE(exchange_rate_to_base, 1)) as amount')
                ->whereBetween('cost_date', [$startDate, $endDate])
                ->groupBy('cost_date')
                ->orderBy('cost_date')
                ->get()
        );

        $cashIn = $paymentInflows->sum('amount');
        $cashOut = $supplierOutflows->sum('amount')
            + $expenseOutflows->sum('amount')
            + $shippingOutflows->sum('amount');

        return $this->success([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'summary' => [
                'cash_in' => round($cashIn, 2),
                'cash_out' => round($cashOut, 2),
                'net_cash_flow' => round($cashIn - $cashOut, 2),
            ],
            'breakdown' => [
                'customer_payments' => $paymentInflows->values(),
                'supplier_payments' => $supplierOutflows->values(),
                'expenses' => $expenseOutflows->values(),
                'shipping_costs' => $shippingOutflows->values(),
            ],
        ], 'Cash flow report generated');
    }

    /**
     * Inventory report
     */
    public function inventory(Request $request): JsonResponse
    {
        $this->authorize('viewAny', StockItem::class);

        $query = StockItem::query()
            ->with(['product:id,name,sku', 'warehouse:id,name', 'batch:id,batch_number,product_id'])
            ->select('stock_items.*');

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->integer('warehouse_id'));
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->integer('product_id'));
        }

        if ($request->boolean('low_stock_only')) {
            $threshold = (float) $request->input('threshold', 10);
            $query->whereRaw('(quantity_on_hand - quantity_reserved) < ?', [$threshold]);
        }

        if ($request->filled('category_id')) {
            $query->whereHas('product.categories', function (Builder $builder) use ($request) {
                $builder->where('categories.id', $request->integer('category_id'));
            });
        }

        $items = $query->get()->map(function (StockItem $item) {
            $available = (float) $item->quantity_on_hand - (float) $item->quantity_reserved;
            $avgCost = $this->getAverageCostForBatch($item->batch_id);

            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product?->name,
                'product_sku' => $item->product?->sku,
                'warehouse_id' => $item->warehouse_id,
                'warehouse_name' => $item->warehouse?->name,
                'batch_id' => $item->batch_id,
                'batch_number' => $item->batch?->batch_number,
                'quantity_on_hand' => (float) $item->quantity_on_hand,
                'quantity_reserved' => (float) $item->quantity_reserved,
                'available_quantity' => $available,
                'estimated_unit_cost_base' => round($avgCost, 4),
                'estimated_value_base' => round($available * $avgCost, 2),
                'updated_at' => optional($item->updated_at)?->toISOString(),
            ];
        });

        return $this->success([
            'summary' => [
                'total_stock_lines' => $items->count(),
                'total_quantity_on_hand' => round($items->sum('quantity_on_hand'), 3),
                'total_quantity_reserved' => round($items->sum('quantity_reserved'), 3),
                'total_available_quantity' => round($items->sum('available_quantity'), 3),
                'estimated_inventory_value_base' => round($items->sum('estimated_value_base'), 2),
                'low_stock_count' => $items->filter(fn (array $item) => $item['available_quantity'] < 10)->count(),
            ],
            'items' => $items->values(),
        ], 'Inventory report generated');
    }

    /**
     * Tax liability report
     */
    public function taxLiability(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Invoice::class);

        [$startDate, $endDate] = $this->resolveDateRange($request);

        $outputTax = (float) Invoice::query()
            ->whereBetween('issue_date', [$startDate, $endDate])
            ->sum(DB::raw('COALESCE(tax_total, 0) * exchange_rate_to_base'));

        $inputTax = (float) SupplierInvoice::query()
            ->whereBetween('issue_date', [$startDate, $endDate])
            ->sum(DB::raw('COALESCE(tax_total, 0) * exchange_rate_to_base'));

        $taxByRule = TransactionTax::query()
            ->with('taxRule:id,name,tax_type')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy('tax_rule_id')
            ->map(function ($rows, $taxRuleId) {
                $rule = $rows->first()->taxRule;

                return [
                    'tax_rule_id' => (int) $taxRuleId,
                    'tax_rule_name' => $rule?->name,
                    'tax_type' => $rule?->tax_type,
                    'occurrences' => $rows->count(),
                    'tax_amount_total' => round((float) $rows->sum('tax_amount'), 2),
                ];
            })
            ->values();

        return $this->success([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'summary' => [
                'output_tax_collected_base' => round($outputTax, 2),
                'input_tax_paid_base' => round($inputTax, 2),
                'net_tax_liability_base' => round($outputTax - $inputTax, 2),
            ],
            'by_rule' => $taxByRule,
        ], 'Tax liability report generated');
    }

    private function resolveDateRange(Request $request): array
    {
        $startDate = Carbon::parse($request->input('start_date', Carbon::now()->startOfMonth()->toDateString()))
            ->startOfDay()
            ->toDateTimeString();
        $endDate = Carbon::parse($request->input('end_date', Carbon::now()->endOfMonth()->toDateString()))
            ->endOfDay()
            ->toDateTimeString();

        return [$startDate, $endDate];
    }

    private function getAverageCostForBatch(?int $batchId): float
    {
        if (! $batchId) {
            return 0.0;
        }

        $result = DB::table('goods_receipt_items')
            ->where('batch_id', $batchId)
            ->selectRaw('SUM(quantity_received * cost_per_unit) / NULLIF(SUM(quantity_received), 0) as avg_cost')
            ->first();

        return (float) ($result->avg_cost ?? 0.0);
    }
}

final class PaymentReportRow
{
    public static function fromQuery($rows)
    {
        return collect($rows)->map(fn ($row) => [
            'date' => Carbon::parse($row->report_date)->toDateString(),
            'amount' => round((float) $row->amount, 2),
        ]);
    }
}
