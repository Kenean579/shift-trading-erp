import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';

import '../../providers/invoice_provider.dart';
import '../../models/invoice.dart';
import 'invoice_detail_screen.dart';
import '../../utils/theme.dart';
import '../../widgets/loading_shimmer.dart';
import '../../widgets/empty_state.dart';

class InvoiceListScreen extends StatefulWidget {
  const InvoiceListScreen({super.key});

  @override
  State<InvoiceListScreen> createState() => _InvoiceListScreenState();
}

class _InvoiceListScreenState extends State<InvoiceListScreen> with SingleTickerProviderStateMixin {
  late TabController _tabController;
  final List<String> _statuses = ['all', 'unpaid', 'partially_paid', 'paid'];

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: _statuses.length, vsync: this);
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<InvoiceProvider>().loadInvoices(refresh: true);
    });
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('invoices'.tr()),
        bottom: TabBar(
          controller: _tabController,
          isScrollable: true,
          onTap: (i) => context.read<InvoiceProvider>().filterByStatus(
            _statuses[i] == 'all' ? null : _statuses[i],
          ),
          tabs: _statuses.map((s) => Tab(text: s.replaceAll('_', ' ').tr())).toList(),
        ),
      ),
      body: Consumer<InvoiceProvider>(
        builder: (context, provider, _) {
          if (provider.isLoading && provider.invoices.isEmpty) {
            return const LoadingShimmer();
          }
          if (provider.invoices.isEmpty) {
            return EmptyState(message: 'no_invoices'.tr(), icon: Icons.receipt_long_outlined);
          }
          return RefreshIndicator(
            onRefresh: () => provider.loadInvoices(refresh: true),
            child: ListView.builder(
              padding: const EdgeInsets.all(12),
              itemCount: provider.invoices.length,
              itemBuilder: (context, index) {
                final inv = provider.invoices[index];
                return InkWell(
                  onTap: () async {
                    await context.read<InvoiceProvider>().loadInvoice(inv.id!);
                    if (context.mounted) {
                      Navigator.push(context, MaterialPageRoute(builder: (_) => const InvoiceDetailScreen()));
                    }
                  },
                  child: _InvoiceCard(invoice: inv),
                );
              },
            ),
          );
        },
      ),
    );
  }
}

class _InvoiceCard extends StatelessWidget {
  final Invoice invoice;
  const _InvoiceCard({required this.invoice});

  @override
  Widget build(BuildContext context) {
    final numFmt = NumberFormat('#,##0.00');
    final status = invoice.status;
    final statusColor = AppTheme.statusColor(status);
    final dueDate = invoice.dueDate;
    final isOverdue = dueDate.isBefore(DateTime.now()) && status != 'paid';

    return Card(
      margin: const EdgeInsets.only(bottom: 10),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Expanded(
                  child: Text(
                  invoice.invoiceNumber,
                    style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                  decoration: BoxDecoration(
                    color: statusColor.withValues(alpha: 0.12),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(
                    status.replaceAll('_', ' ').toUpperCase(),
                    style: TextStyle(color: statusColor, fontSize: 11, fontWeight: FontWeight.bold),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 8),
            Row(
              children: [
                const Icon(Icons.person_outline, size: 14, color: Colors.grey),
                const SizedBox(width: 4),
                Text(
                  invoice.customerName ?? 'N/A',
                  style: TextStyle(color: Colors.grey.shade700, fontSize: 13),
                ),
              ],
            ),
            const SizedBox(height: 4),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'ETB ${numFmt.format(invoice.grandTotal)}',
                  style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 17),
                ),
                Text(
                  isOverdue ? 'OVERDUE' : 'Due: ${DateFormat('MMM d, y').format(dueDate)}',
                  style: TextStyle(
                    fontSize: 12,
                    color: isOverdue ? Colors.red : Colors.grey.shade600,
                    fontWeight: isOverdue ? FontWeight.bold : FontWeight.normal,
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}
