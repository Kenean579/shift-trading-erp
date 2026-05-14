import 'package:flutter/material.dart';
import 'package:easy_localization/easy_localization.dart';
import 'package:provider/provider.dart';
import 'package:fl_chart/fl_chart.dart';
import '../../providers/report_provider.dart';

class ReportDashboardScreen extends StatefulWidget {
  const ReportDashboardScreen({super.key});

  @override
  State<ReportDashboardScreen> createState() => _ReportDashboardScreenState();
}

class _ReportDashboardScreenState extends State<ReportDashboardScreen> {
  @override
  void initState() {
    super.initState();
    context.read<ReportProvider>().loadProfitLoss(from: '2024-01-01', to: '2024-12-31');
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('reports'.tr())),
      body: Consumer<ReportProvider>(
        builder: (context, provider, _) {
          if (provider.isLoading) {
            return const Center(child: CircularProgressIndicator());
          }

          return SingleChildScrollView(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('profit_loss'.tr(), style: Theme.of(context).textTheme.titleLarge),
                const SizedBox(height: 16),
                _buildProfitLossCard(provider.reportData),
                
                const SizedBox(height: 32),
                
                Text('inventory_report'.tr(), style: Theme.of(context).textTheme.titleLarge),
                const SizedBox(height: 16),
                _buildInventoryDistributionChart(),
              ],
            ),
          );
        },
      ),
    );
  }

  Widget _buildProfitLossCard(Map<String, dynamic> data) {
    final double revenue = (num.tryParse(data['total_revenue']?.toString() ?? '') ?? 0.0).toDouble();
    final double expenses = (num.tryParse(data['total_expenses']?.toString() ?? '') ?? 0.0).toDouble();
    final double netProfit = (num.tryParse(data['net_profit']?.toString() ?? '') ?? 0.0).toDouble();

    return Card(
      child: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          children: [
            _reportRow('total_revenue'.tr(), '${revenue.toStringAsFixed(2)} ETB', Colors.green),
            const Divider(height: 32),
            _reportRow('total_expenses'.tr(), '${expenses.toStringAsFixed(2)} ETB', Colors.red),
            const Divider(height: 32),
            _reportRow('net_profit'.tr(), '${netProfit.toStringAsFixed(2)} ETB', Colors.blue, isBold: true),
          ],
        ),
      ),
    );
  }

  Widget _reportRow(String label, String value, Color color, {bool isBold = false}) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(label, style: TextStyle(fontSize: 16, fontWeight: isBold ? FontWeight.bold : FontWeight.normal)),
        Text(
          value,
          style: TextStyle(
            fontSize: 16,
            fontWeight: FontWeight.bold,
            color: color,
          ),
        ),
      ],
    );
  }

  Widget _buildInventoryDistributionChart() {
    // Ideally this would come from provider.inventoryData
    return SizedBox(
      height: 300,
      child: PieChart(
        PieChartData(
          sections: [
            PieChartSectionData(value: 40, title: 'Wheat', color: Colors.amber, radius: 80, titleStyle: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Colors.white)),
            PieChartSectionData(value: 30, title: 'Maize', color: Colors.green, radius: 80, titleStyle: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Colors.white)),
            PieChartSectionData(value: 20, title: 'Teff', color: Colors.brown, radius: 80, titleStyle: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Colors.white)),
            PieChartSectionData(value: 10, title: 'Others', color: Colors.grey, radius: 80, titleStyle: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Colors.white)),
          ],
          centerSpaceRadius: 40,
        ),
      ),
    );
  }
}
