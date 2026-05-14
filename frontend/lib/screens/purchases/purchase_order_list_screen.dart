import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../providers/purchase_order_provider.dart';
import '../../widgets/loading_shimmer.dart';
import '../../widgets/empty_state.dart';
import 'purchase_form_screen.dart';

class PurchaseOrderListScreen extends StatefulWidget {
  const PurchaseOrderListScreen({super.key});

  @override
  State<PurchaseOrderListScreen> createState() => _PurchaseOrderListScreenState();
}

class _PurchaseOrderListScreenState extends State<PurchaseOrderListScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<PurchaseOrderProvider>().loadOrders();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('purchase_orders'.tr()),
      ),
      body: Consumer<PurchaseOrderProvider>(
        builder: (context, provider, _) {
          if (provider.isLoading && provider.orders.isEmpty) {
            return const LoadingShimmer();
          }

          if (provider.error != null && provider.orders.isEmpty) {
            return Center(child: Text(provider.error!));
          }

          if (provider.orders.isEmpty) {
            return EmptyState(
              message: 'no_data'.tr(),
              icon: Icons.shopping_bag_outlined,
            );
          }

          return RefreshIndicator(
            onRefresh: () => provider.loadOrders(refresh: true),
            child: ListView.builder(
              padding: const EdgeInsets.all(12),
              itemCount: provider.orders.length + (provider.currentPage < provider.lastPage ? 1 : 0),
              itemBuilder: (context, index) {
                if (index == provider.orders.length) {
                  Future.microtask(() => provider.loadNextPage());
                  return const Center(child: Padding(
                    padding: EdgeInsets.symmetric(vertical: 16),
                    child: CircularProgressIndicator(),
                  ));
                }

                final order = provider.orders[index];
                return _PurchaseOrderCard(order: order);
              },
            ),
          );
        },
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () {
          Navigator.push(context, MaterialPageRoute(builder: (_) => const PurchaseFormScreen()));
        },
        child: const Icon(Icons.add),
      ),
    );
  }
}

class _PurchaseOrderCard extends StatelessWidget {
  final Map<String, dynamic> order;

  const _PurchaseOrderCard({required this.order});

  @override
  Widget build(BuildContext context) {
    final status = order['status'] ?? 'pending';
    final color = status == 'received' ? Colors.green : Colors.orange;

    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      child: ListTile(
        title: Text(
          "${'order_number'.tr()}: ${order['po_number'] ?? order['order_number'] ?? '#---'}",
          style: const TextStyle(fontWeight: FontWeight.bold),
        ),
        subtitle: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(order['supplier']?['company_name'] ?? order['supplier']?['name'] ?? 'Unknown Supplier'),
            Text(order['order_date'] ?? ''),
          ],
        ),
        trailing: Container(
          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
          decoration: BoxDecoration(
            color: color.withValues(alpha: 0.1),
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: color),
          ),
          child: Text(
            status.toString().toUpperCase(),
            style: TextStyle(color: color, fontSize: 10, fontWeight: FontWeight.bold),
          ),
        ),
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (_) => const PurchaseFormScreen()),
          );
        },
      ),
    );
  }
}
