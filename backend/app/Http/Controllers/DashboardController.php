<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\SalesOrder;
use App\Models\StockItem;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class DashboardController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', SalesOrder::class); // Requires some basic view permission

        // Today's Stats
        $today = Carbon::today()->toDateString();
        
        $todaySales = \App\Models\SalesOrderItem::whereHas('order', function($q) use ($today) {
            $q->whereDate('order_date', $today);
        })->sum('line_total');
        
        $todayPurchases = \App\Models\PurchaseOrderItem::whereHas('purchaseOrder', function($q) use ($today) {
            $q->whereDate('order_date', $today);
        })->sum('line_total');
        
        $todayExpenses = \App\Models\Expense::whereDate('expense_date', $today)->sum('amount');

        // Monthly Stats
        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $monthEnd = Carbon::now()->endOfMonth()->toDateString();

        $monthlySales = \App\Models\SalesOrderItem::whereHas('order', function($q) use ($monthStart, $monthEnd) {
            $q->whereBetween('order_date', [$monthStart, $monthEnd]);
        })->sum('line_total');
        
        $monthlyPurchases = \App\Models\PurchaseOrderItem::whereHas('purchaseOrder', function($q) use ($monthStart, $monthEnd) {
            $q->whereBetween('order_date', [$monthStart, $monthEnd]);
        })->sum('line_total');
        $monthlyExpenses = \App\Models\Expense::whereBetween('expense_date', [$monthStart, $monthEnd])->sum('amount');
        $employeeCosts = \App\Models\EmployeePayment::whereBetween('payment_date', [$monthStart, $monthEnd])->sum('amount');

        $monthlyProfit = $monthlySales - ($monthlyPurchases + $monthlyExpenses + $employeeCosts);

        $totalRevenueBase = Invoice::where('status', 'paid')
            ->whereBetween('issue_date', [$monthStart, $monthEnd])
            ->sum(DB::raw('grand_total * exchange_rate_to_base'));

        $lowStockCount = StockItem::where('quantity', '<', 10)->count();

        // Recent Activity
        $recentActivities = \App\Models\ActivityLog::with('user:id,name')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Sales Trend (Last 6 months)
        $salesTrend = Invoice::selectRaw('DATE_FORMAT(issue_date, "%Y-%m") as month, SUM(grand_total * exchange_rate_to_base) as total')
            ->where('issue_date', '>=', Carbon::now()->subMonths(6)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return $this->success([
            'total_sales' => SalesOrder::count(),
            'current_month_revenue' => $totalRevenueBase,
            'low_stock_count' => $lowStockCount,
            'pending_invoices' => Invoice::whereIn('status', ['unpaid', 'partially_paid'])->count(),
            'today_purchases' => (float)$todayPurchases,
            'today_sales' => (float)$todaySales,
            'today_expenses' => (float)$todayExpenses,
            'monthly_profit' => (float)$monthlyProfit,
            'employee_costs' => (float)$employeeCosts,
            'recent_activities' => $recentActivities,
            'sales_trend' => $salesTrend,
        ], 'Dashboard KPIs retrieved');
    }
}
