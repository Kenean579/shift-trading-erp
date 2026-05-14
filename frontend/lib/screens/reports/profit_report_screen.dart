import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../providers/report_provider.dart';
import '../../widgets/loading_shimmer.dart';

class ProfitReportScreen extends StatefulWidget {
  const ProfitReportScreen({super.key});

  @override
  State<ProfitReportScreen> createState() => _ProfitReportScreenState();
}

class _ProfitReportScreenState extends State<ProfitReportScreen> {
  DateTime _fromDate = DateTime(DateTime.now().year, DateTime.now().month, 1);
  DateTime _toDate = DateTime.now();

  @override
  void initState() {
    super.initState();
    _load();
  }

  void _load() {
    context.read<ReportProvider>().loadProfitLoss(
      from: _fromDate.toIso8601String().split('T')[0],
      to: _toDate.toIso8601String().split('T')[0],
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('profit_loss'.tr()),
      ),
      body: Column(
        children: [
          // Date Pickers
          Padding(
            padding: const EdgeInsets.all(16),
            child: Row(
              children: [
                Expanded(
                  child: OutlinedButton.icon(
                    onPressed: () async {
                      final picked = await showDatePicker(
                        context: context,
                        initialDate: _fromDate,
                        firstDate: DateTime(2020),
                        lastDate: DateTime.now(),
                      );
                      if (picked != null) {
                        setState(() => _fromDate = picked);
                        _load();
                      }
                    },
                    icon: const Icon(Icons.calendar_today, size: 16),
                    label: Text("${'from_date'.tr()}: ${DateFormat('dd/MM/yyyy').format(_fromDate)}"),
                  ),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: OutlinedButton.icon(
                    onPressed: () async {
                      final picked = await showDatePicker(
                        context: context,
                        initialDate: _toDate,
                        firstDate: DateTime(2020),
                        lastDate: DateTime.now(),
                      );
                      if (picked != null) {
                        setState(() => _toDate = picked);
                        _load();
                      }
                    },
                    icon: const Icon(Icons.calendar_today, size: 16),
                    label: Text("${'to_date'.tr()}: ${DateFormat('dd/MM/yyyy').format(_toDate)}"),
                  ),
                ),
              ],
            ),
          ),

          Expanded(
            child: Consumer<ReportProvider>(
              builder: (context, provider, _) {
                if (provider.isLoading) return const LoadingShimmer();
                if (provider.error != null) return Center(child: Text(provider.error!));
                
                final data = provider.profitLoss;

                final double netProfit = (num.tryParse(data['net_profit']?.toString() ?? '') ?? 0.0).toDouble();
                final bool isProfit = netProfit >= 0;

                return ListView(
                  padding: const EdgeInsets.all(16),
                  children: [
                    _ReportItem(label: 'total_revenue'.tr(), value: data['total_revenue'], isPositive: true),
                    _ReportItem(label: 'total_purchases'.tr(), value: data['total_purchases'], isPositive: false),
                    _ReportItem(label: 'total_expenses'.tr(), value: data['total_expenses'], isPositive: false),
                    _ReportItem(label: 'employee_costs_total'.tr(), value: data['employee_costs'], isPositive: false),
                    const Divider(height: 32, thickness: 2),
                    Container(
                      padding: const EdgeInsets.all(20),
                      decoration: BoxDecoration(
                        color: isProfit ? Colors.green.shade50 : Colors.red.shade50,
                        borderRadius: BorderRadius.circular(16),
                        border: Border.all(color: isProfit ? Colors.green : Colors.red),
                      ),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(
                            isProfit ? 'profit'.tr() : 'loss'.tr(),
                            style: TextStyle(
                              fontSize: 24,
                              fontWeight: FontWeight.bold,
                              color: isProfit ? Colors.green.shade900 : Colors.red.shade900,
                            ),
                          ),
                          Text(
                            "${data['net_profit']} ETB",
                            style: TextStyle(
                              fontSize: 24,
                              fontWeight: FontWeight.bold,
                              color: isProfit ? Colors.green.shade900 : Colors.red.shade900,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}

class _ReportItem extends StatelessWidget {
  final String label;
  final dynamic value;
  final bool isPositive;

  const _ReportItem({required this.label, required this.value, required this.isPositive});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 12),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(fontSize: 16)),
          Text(
            "${isPositive ? '' : '- '}$value ETB",
            style: TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.bold,
              color: isPositive ? Colors.green.shade700 : Colors.red.shade700,
            ),
          ),
        ],
      ),
    );
  }
}
