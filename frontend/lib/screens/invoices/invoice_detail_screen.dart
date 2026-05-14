import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import 'package:easy_localization/easy_localization.dart';

import '../../providers/invoice_provider.dart';
import '../../models/invoice.dart';
import '../../utils/theme.dart';
import '../../widgets/loading_shimmer.dart';

class InvoiceDetailScreen extends StatelessWidget {
  const InvoiceDetailScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Consumer<InvoiceProvider>(
      builder: (context, provider, _) {
    if (provider.isLoading || provider.selectedInvoice == null) {
      return const Scaffold(body: LoadingShimmer());
    }

    final invoice = provider.selectedInvoice!;

        final NumberFormat numFmt = NumberFormat('#,##0.00');
        final DateFormat dateFmt = DateFormat('yyyy-MM-dd');
        final statusColor = AppTheme.statusColor(invoice.status);

        return Scaffold(
          appBar: AppBar(
            title: Text('invoice'.tr()),
            actions: [
              IconButton(
                icon: const Icon(Icons.payment),
                onPressed: () => _showPaymentDialog(context, provider, invoice.id!),
              ),
            ],
          ),
          body: ListView(
            padding: const EdgeInsets.all(16),
            children: [
              ListTile(
                title: Text(invoice.invoiceNumber),
                subtitle: Text(invoice.customerName ?? ''),
                trailing: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                  decoration: BoxDecoration(
                    color: statusColor.withValues(alpha: 0.12),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Text(
                    invoice.status.replaceAll('_', ' ').toUpperCase(),
                    style: TextStyle(color: statusColor, fontSize: 12),
                  ),
                ),
              ),
              const Divider(),
              _detailRow('issue_date'.tr(), dateFmt.format(invoice.issueDate)),
              _detailRow('due_date'.tr(), dateFmt.format(invoice.dueDate)),
              _detailRow('grand_total'.tr(), '${invoice.currency ?? 'ETB'} ${numFmt.format(invoice.grandTotal)}'),
              const SizedBox(height: 16),
              Text('items'.tr(), style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
              const SizedBox(height: 8),
              ..._buildItems(invoice.items),
            ],
          ),
        );
      },
    );
  }

  Widget _detailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(fontWeight: FontWeight.w600)),
          Text(value),
        ],
      ),
    );
  }

  List<Widget> _buildItems(List<InvoiceItem> items) {
    if (items.isEmpty) {
      return [Text('no_items'.tr())];
    }
    return items.map((item) {
      final name = item.description ?? 'Item';
      final qty = item.quantity;
      final unit = item.unit ?? '';
      final price = item.unitPrice;
      final total = item.subtotal;
      final NumberFormat fmt = NumberFormat('#,##0.00');
      return ListTile(
        title: Text(name),
        subtitle: Text('$qty $unit • ${fmt.format(price)} per $unit'),
        trailing: Text(fmt.format(total)),
      );
    }).toList();
  }

  void _showPaymentDialog(BuildContext context, InvoiceProvider provider, int invoiceId) {
    final amountCtrl = TextEditingController();
    showDialog(
      context: context,
      builder: (_) => AlertDialog(
        title: Text('record_payment'.tr()),
        content: TextField(
          controller: amountCtrl,
          keyboardType: const TextInputType.numberWithOptions(decimal: true),
          decoration: InputDecoration(labelText: 'amount'.tr()),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context), child: Text('cancel'.tr())),
          TextButton(
            onPressed: () async {
              final amount = double.tryParse(amountCtrl.text) ?? 0.0;
              final data = {'amount': amount, 'date': DateFormat('yyyy-MM-dd').format(DateTime.now())};
              final success = await provider.recordPayment(invoiceId, data);
              if (success && context.mounted) {
                Navigator.pop(context);
                ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('payment_saved'.tr())));
              }
            },
            child: Text('save'.tr()),
          ),
        ],
      ),
    );
  }
}
