<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\SalesOrder;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class ProfitCalculationService
{
    /**
     * Calculate profit for a specific sales order.
     */
    public function calculateOrderProfit(int $orderId): float
    {
        $order = SalesOrder::with(['invoices', 'items'])->find($orderId);
        if (! $order) {
            return 0.0;
        }

        // 1. Revenue (Sum of invoices in base currency)
        $revenue = $order->invoices->sum(function ($invoice) {
            return $invoice->grand_total * $invoice->exchange_rate_to_base;
        });

        // 2. COGS (Cost of Goods Sold)
        $cogs = 0.0;
        $movements = StockMovement::where('reference_type', SalesOrder::class)
            ->where('reference_id', $orderId)
            ->where('movement_type', 'sale')
            ->get();

        foreach ($movements as $movement) {
            // Simplistic approach: calculate average cost for the batch at the time
            // A real world scenario might store the unit_cost in the movement directly.
            // Assuming we calculate it based on GoodsReceiptItem for that batch
            $unitCost = $this->getAverageCostForBatch($movement->batch_id);
            $cogs += abs($movement->quantity_change) * $unitCost;
        }

        // 3. Associated Expenses (e.g., shipping costs, commissions, specific order expenses)
        $expenses = Expense::where('linked_transaction_type', SalesOrder::class)
            ->where('linked_transaction_id', $orderId)
            ->get()
            ->sum(function ($expense) {
                return $expense->amount * $expense->exchange_rate_to_base;
            });

        return $revenue - $cogs - $expenses;
    }

    /**
     * Simple average cost calculation for a batch.
     */
    private function getAverageCostForBatch(?int $batchId): float
    {
        if (! $batchId) {
            return 0.0;
        }

        $result = DB::table('goods_receipt_items')
            ->join('goods_receipts', 'goods_receipt_items.receipt_id', '=', 'goods_receipts.id')
            ->where('batch_id', $batchId)
            ->selectRaw('SUM(quantity_received * cost_per_unit) / SUM(quantity_received) as avg_cost')
            ->first();

        return (float) ($result->avg_cost ?? 0.0);
    }

    /**
     * Get overall profit report for a date range.
     */
    public function getOverallProfit(string $startDate, string $endDate): array
    {
        // Total Revenue
        $revenue = DB::table('invoices')
            ->whereBetween('issue_date', [$startDate, $endDate])
            ->whereIn('status', ['paid', 'partially_paid'])
            ->selectRaw('SUM(grand_total * exchange_rate_to_base) as total')
            ->value('total') ?? 0.0;

        // Total COGS (simplified for range by aggregating order profits or fetching movements)
        // Here we just estimate by doing movements in the period
        $movements = StockMovement::whereBetween('created_at', [$startDate, $endDate])
            ->where('movement_type', 'sale')
            ->get();

        $cogs = 0.0;
        foreach ($movements as $m) {
            $cogs += abs($m->quantity_change) * $this->getAverageCostForBatch($m->batch_id);
        }

        // Total Expenses
        $expenses = DB::table('expenses')
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->selectRaw('SUM(amount * exchange_rate_to_base) as total')
            ->value('total') ?? 0.0;

        return [
            'revenue' => (float) $revenue,
            'cogs' => (float) $cogs,
            'expenses' => (float) $expenses,
            'net_profit' => (float) ($revenue - $cogs - $expenses),
        ];
    }
}
