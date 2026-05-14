class DashboardData {
  final int totalSales;
  final double currentMonthRevenue;
  final int lowStockCount;
  final int pendingInvoices;
  final double todayPurchases;
  final double todaySales;
  final double todayExpenses;
  final double monthlyProfit;
  final double employeeCosts;
  final List<DashboardActivity> recentActivities;
  final List<SalesTrend> salesTrend;

  DashboardData({
    required this.totalSales,
    required this.currentMonthRevenue,
    required this.lowStockCount,
    required this.pendingInvoices,
    required this.todayPurchases,
    required this.todaySales,
    required this.todayExpenses,
    required this.monthlyProfit,
    required this.employeeCosts,
    required this.recentActivities,
    required this.salesTrend,
  });

  factory DashboardData.fromJson(Map<String, dynamic> json) {
    return DashboardData(
      totalSales: json['total_sales'] ?? 0,
      currentMonthRevenue: (num.tryParse(json['current_month_revenue']?.toString() ?? '') ?? 0.0).toDouble(),
      lowStockCount: json['low_stock_count'] ?? 0,
      pendingInvoices: json['pending_invoices'] ?? 0,
      todayPurchases: (num.tryParse(json['today_purchases']?.toString() ?? '') ?? 0.0).toDouble(),
      todaySales: (num.tryParse(json['today_sales']?.toString() ?? '') ?? 0.0).toDouble(),
      todayExpenses: (num.tryParse(json['today_expenses']?.toString() ?? '') ?? 0.0).toDouble(),
      monthlyProfit: (num.tryParse(json['monthly_profit']?.toString() ?? '') ?? 0.0).toDouble(),
      employeeCosts: (num.tryParse(json['employee_costs']?.toString() ?? '') ?? 0.0).toDouble(),
      recentActivities: (json['recent_activities'] as List? ?? [])
          .map((e) => DashboardActivity.fromJson(e))
          .toList(),
      salesTrend: (json['sales_trend'] as List? ?? [])
          .map((e) => SalesTrend.fromJson(e))
          .toList(),
    );
  }
}

class DashboardActivity {
  final String action;
  final String entityType;
  final dynamic entityId;
  final String? userName;
  final DateTime createdAt;

  DashboardActivity({
    required this.action,
    required this.entityType,
    required this.entityId,
    this.userName,
    required this.createdAt,
  });

  factory DashboardActivity.fromJson(Map<String, dynamic> json) {
    return DashboardActivity(
      action: json['action'],
      entityType: json['entity_type'] ?? '',
      entityId: json['entity_id'],
      userName: json['user']?['name'],
      createdAt: DateTime.parse(json['created_at']),
    );
  }
}

class SalesTrend {
  final String month;
  final double total;

  SalesTrend({required this.month, required this.total});

  factory SalesTrend.fromJson(Map<String, dynamic> json) {
    return SalesTrend(
      month: json['month'],
      total: (num.tryParse(json['total']?.toString() ?? '') ?? 0.0).toDouble(),
    );
  }
}
