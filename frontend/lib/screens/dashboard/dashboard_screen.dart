import 'package:flutter/material.dart';
import 'package:fl_chart/fl_chart.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';

import '../../providers/dashboard_provider.dart';
import '../../providers/auth_provider.dart';
import '../../models/dashboard.dart';
import '../../utils/theme.dart';
import '../../widgets/loading_shimmer.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<DashboardProvider>().loadDashboard();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Consumer<DashboardProvider>(
      builder: (context, provider, _) {
        if (provider.isLoading && provider.kpis == null) {
          return const LoadingShimmer();
        }

        if (provider.error != null && provider.kpis == null) {
          return Center(
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                const Icon(Icons.cloud_off, size: 64, color: Colors.grey),
                const SizedBox(height: 16),
                Text(provider.error!,
                    style: const TextStyle(color: Colors.grey)),
                const SizedBox(height: 16),
                ElevatedButton.icon(
                  onPressed: () => provider.loadDashboard(),
                  icon: const Icon(Icons.refresh),
                  label: Text('retry'.tr()),
                ),
              ],
            ),
          );
        }

        final kpis = provider.kpis;
        if (kpis == null) return const SizedBox.shrink();

        final user = context.read<AuthProvider>().user;
        final numFmt = NumberFormat('#,##0.00');
        final avatarLetter = (user?.name != null && user!.name.isNotEmpty)
            ? user.name[0].toUpperCase()
            : 'U';

        return LayoutBuilder(
          builder: (context, constraints) {
            final bool isWide = constraints.maxWidth > 800;
            final int crossAxisCount =
                constraints.maxWidth > 1200 ? 4 : (isWide ? 3 : 2);
            final double horizontalPadding = isWide
                ? (constraints.maxWidth - 1200).clamp(16.0, double.infinity) / 2
                : 16.0;

            return RefreshIndicator(
              onRefresh: () => provider.loadDashboard(),
              child: ListView(
                  padding: EdgeInsets.fromLTRB(
                      horizontalPadding, 0, horizontalPadding, 100),
                  children: [
                    const SizedBox(height: 16),
                    // Header
                    Row(
                      children: [
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                '${'welcome_back'.tr()}, ${user?.name ?? ''}!',
                                style: Theme.of(context)
                                    .textTheme
                                    .headlineSmall
                                    ?.copyWith(fontWeight: FontWeight.bold),
                              ),
                              Text(
                                DateFormat('EEEE, MMMM d, yyyy')
                                    .format(DateTime.now()),
                                style: TextStyle(
                                    color: Colors.grey.shade600, fontSize: 14),
                              ),
                            ],
                          ),
                        ),
                        CircleAvatar(
                          radius: 24,
                          backgroundColor: AppTheme.primaryColor,
                          child: Text(
                            avatarLetter,
                            style: const TextStyle(
                                color: Colors.white,
                                fontWeight: FontWeight.bold,
                                fontSize: 18),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 24),

                    // KPI Cards
                    GridView.count(
                      shrinkWrap: true,
                      physics: const NeverScrollableScrollPhysics(),
                      crossAxisCount: crossAxisCount,
                      childAspectRatio: isWide ? 1.6 : 1.3,
                      crossAxisSpacing: 16,
                      mainAxisSpacing: 16,
                      children: [
                        _KpiCard(
                          title: 'today_purchases'.tr(),
                          value: 'ETB ${numFmt.format(kpis.todayPurchases)}',
                          icon: Icons.shopping_bag_outlined,
                          color: const Color(0xFF1565C0),
                        ),
                        _KpiCard(
                          title: 'today_sales'.tr(),
                          value: 'ETB ${numFmt.format(kpis.todaySales)}',
                          icon: Icons.shopping_cart_outlined,
                          color: const Color(0xFF2E7D32),
                        ),
                        _KpiCard(
                          title: 'today_expenses'.tr(),
                          value: 'ETB ${numFmt.format(kpis.todayExpenses)}',
                          icon: Icons.money_off_outlined,
                          color: const Color(0xFFE65100),
                        ),
                        _KpiCard(
                          title: kpis.monthlyProfit >= 0 ? 'profit'.tr() : 'loss'.tr(),
                          value: 'ETB ${numFmt.format(kpis.monthlyProfit)}',
                          icon: Icons.account_balance_wallet_outlined,
                          color: kpis.monthlyProfit >= 0 ? Colors.green : Colors.red,
                          isHighlight: true,
                        ),
                        _KpiCard(
                          title: 'employee_costs'.tr(),
                          value: 'ETB ${numFmt.format(kpis.employeeCosts)}',
                          icon: Icons.people_outline,
                          color: const Color(0xFF7B1FA2),
                        ),
                        _KpiCard(
                          title: 'pending_payments'.tr(),
                          value: kpis.pendingInvoices.toString(),
                          icon: Icons.receipt_long_outlined,
                          color: const Color(0xFFC62828),
                        ),
                      ],
                    ),
                    const SizedBox(height: 32),

                    // Sales Trend Chart
                    if (kpis.salesTrend.isNotEmpty) ...[
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text('sales_trend_6m'.tr(),
                              style: Theme.of(context)
                                  .textTheme
                                  .titleMedium
                                  ?.copyWith(fontWeight: FontWeight.bold)),
                        ],
                      ),
                      const SizedBox(height: 12),
                      Container(
                        height: 200,
                        padding: const EdgeInsets.fromLTRB(0, 16, 16, 8),
                        decoration: BoxDecoration(
                          color: Theme.of(context).cardColor,
                          borderRadius: BorderRadius.circular(16),
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black.withValues(alpha: 0.05),
                              blurRadius: 10,
                              offset: const Offset(0, 4),
                            ),
                          ],
                        ),
                        child: LineChart(
                          LineChartData(
                            gridData: FlGridData(
                              show: true,
                              drawVerticalLine: false,
                              getDrawingHorizontalLine: (value) => FlLine(
                                color: Colors.grey.withValues(alpha: 0.2),
                                strokeWidth: 1,
                              ),
                            ),
                            titlesData: FlTitlesData(
                              rightTitles: const AxisTitles(
                                  sideTitles: SideTitles(showTitles: false)),
                              topTitles: const AxisTitles(
                                  sideTitles: SideTitles(showTitles: false)),
                              bottomTitles: AxisTitles(
                                sideTitles: SideTitles(
                                  showTitles: true,
                                  reservedSize: 30,
                                  getTitlesWidget: (value, meta) {
                                    final idx = value.toInt();
                                    if (idx < 0 || idx >= kpis.salesTrend.length) {
                                      return const SizedBox.shrink();
                                    }
                                    final month = kpis.salesTrend[idx].month;
                                    return Padding(
                                      padding: const EdgeInsets.only(top: 4),
                                      child: Text(month.substring(5),
                                          style: const TextStyle(fontSize: 10)),
                                    );
                                  },
                                ),
                              ),
                              leftTitles: AxisTitles(
                                sideTitles: SideTitles(
                                  showTitles: true,
                                  reservedSize: 50,
                                  getTitlesWidget: (value, meta) => Text(
                                    '${(value / 1000).toStringAsFixed(0)}k',
                                    style: const TextStyle(fontSize: 10),
                                  ),
                                ),
                              ),
                            ),
                            borderData: FlBorderData(show: false),
                            lineBarsData: [
                              LineChartBarData(
                                spots: kpis.salesTrend
                                    .asMap()
                                    .entries
                                    .map((e) =>
                                        FlSpot(e.key.toDouble(), e.value.total))
                                    .toList(),
                                isCurved: true,
                                color: AppTheme.primaryColor,
                                barWidth: 3,
                                belowBarData: BarAreaData(
                                  show: true,
                                  color: AppTheme.primaryColor
                                      .withValues(alpha: 0.1),
                                ),
                                dotData: const FlDotData(show: true),
                              ),
                            ],
                          ),
                        ),
                      ),
                      const SizedBox(height: 28),
                    ],

                    // Recent Activity
                    if (kpis.recentActivities.isNotEmpty) ...[
                      Text('recent_activity'.tr(),
                          style: Theme.of(context)
                              .textTheme
                              .titleMedium
                              ?.copyWith(fontWeight: FontWeight.bold)),
                      const SizedBox(height: 12),
                      ...kpis.recentActivities
                          .take(8)
                          .map((activity) => _ActivityTile(activity: activity)),
                    ],
                  ]),
            );
          },
        );
      },
    );
  }
}

class _KpiCard extends StatelessWidget {
  final String title;
  final String value;
  final IconData icon;
  final Color color;
  final bool isHighlight;

  const _KpiCard({
    required this.title,
    required this.value,
    required this.icon,
    required this.color,
    this.isHighlight = false,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: isHighlight ? color.withValues(alpha: 0.1) : Theme.of(context).cardColor,
        borderRadius: BorderRadius.circular(16),
        border: isHighlight ? Border.all(color: color, width: 2) : null,
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.06),
            blurRadius: 8,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      padding: const EdgeInsets.all(16),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Container(
            padding: const EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.12),
              borderRadius: BorderRadius.circular(10),
            ),
            child: Icon(icon, color: color, size: isHighlight ? 24 : 20),
          ),
          const SizedBox(height: 4),
          Flexible(
            child: FittedBox(
              fit: BoxFit.scaleDown,
              child: Text(
                value,
                style: TextStyle(
                  fontSize: isHighlight ? 24 : 18,
                  fontWeight: FontWeight.bold,
                  color: isHighlight ? color : Theme.of(context).textTheme.bodyLarge?.color,
                ),
              ),
            ),
          ),

          Text(
            title,
            style: TextStyle(
              fontSize: isHighlight ? 12 : 11, 
              color: isHighlight ? color : Colors.grey.shade600,
              fontWeight: isHighlight ? FontWeight.bold : FontWeight.normal,
            ),
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
          ),
        ],
      ),
    );
  }
}

class _ActivityTile extends StatelessWidget {
  final DashboardActivity activity;

  const _ActivityTile({required this.activity});

  @override
  Widget build(BuildContext context) {
    final entityName = activity.entityType.split('\\').last;
    final actionColor = _actionColor(activity.action);

    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        children: [
          Container(
            width: 8,
            height: 8,
            decoration: BoxDecoration(
              color: actionColor,
              shape: BoxShape.circle,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: RichText(
              text: TextSpan(
                style:
                    DefaultTextStyle.of(context).style.copyWith(fontSize: 13),
                children: [
                  TextSpan(
                    text: activity.userName ?? 'System',
                    style: const TextStyle(fontWeight: FontWeight.w600),
                  ),
                  TextSpan(text: ' ${activity.action} '),
                  TextSpan(
                    text: '$entityName #${activity.entityId}',
                    style: const TextStyle(color: AppTheme.primaryColor),
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(width: 8),
          Text(
            _timeAgo(activity.createdAt),
            style: TextStyle(fontSize: 11, color: Colors.grey.shade500),
          ),
        ],
      ),
    );
  }

  Color _actionColor(String action) {
    switch (action) {
      case 'created':
        return Colors.green;
      case 'updated':
        return Colors.blue;
      case 'deleted':
        return Colors.red;
      default:
        return Colors.grey;
    }
  }

  String _timeAgo(DateTime dt) {
    final diff = DateTime.now().difference(dt);
    if (diff.inMinutes < 60) return '${diff.inMinutes}m';
    if (diff.inHours < 24) return '${diff.inHours}h';
    return '${diff.inDays}d';
  }
}
