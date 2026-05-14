import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../providers/inventory_provider.dart';
import '../../widgets/loading_shimmer.dart';
import '../../widgets/empty_state.dart';
import 'inventory_adjustment_screen.dart';

class StockListScreen extends StatefulWidget {
  const StockListScreen({super.key});

  @override
  State<StockListScreen> createState() => _StockListScreenState();
}

class _StockListScreenState extends State<StockListScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<InventoryProvider>().loadStock();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('inventory'.tr()),
        actions: [
          IconButton(
            icon: const Icon(Icons.tune),
            onPressed: () {
              // Show filter dialog
            },
          ),
        ],
      ),
      body: Consumer<InventoryProvider>(
        builder: (context, provider, _) {
          if (provider.isLoading && provider.stockItems.isEmpty) {
            return const LoadingShimmer();
          }

          if (provider.error != null && provider.stockItems.isEmpty) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  const Icon(Icons.error_outline, size: 48, color: Colors.red),
                  const SizedBox(height: 16),
                  Text(provider.error!),
                  const SizedBox(height: 16),
                  ElevatedButton(
                    onPressed: () => provider.loadStock(refresh: true),
                    child: Text('retry'.tr()),
                  ),
                ],
              ),
            );
          }

          if (provider.stockItems.isEmpty) {
            return EmptyState(
              message: 'no_data'.tr(),
              icon: Icons.inventory_2_outlined,
            );
          }

          return RefreshIndicator(
            onRefresh: () => provider.loadStock(refresh: true),
            child: ListView.builder(
              padding: const EdgeInsets.all(12),
              itemCount: provider.stockItems.length + (provider.currentPage < provider.lastPage ? 1 : 0),
              itemBuilder: (context, index) {
                if (index == provider.stockItems.length) {
                  provider.loadNextPage();
                  return const Center(child: CircularProgressIndicator());
                }

                final item = provider.stockItems[index];
                return _StockCard(item: item);
              },
            ),
          );
        },
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (_) => const InventoryAdjustmentScreen()),
          );
        },
        child: const Icon(Icons.add),
      ),
    );
  }
}

class _StockCard extends StatelessWidget {
  final dynamic item;

  const _StockCard({required this.item});

  @override
  Widget build(BuildContext context) {
    final bool isLowStock = item.quantity < 100; // Mock threshold

    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      child: ListTile(
        leading: CircleAvatar(
          backgroundColor: isLowStock ? Colors.red.shade100 : Colors.green.shade100,
          child: Icon(
            Icons.inventory,
            color: isLowStock ? Colors.red : Colors.green,
          ),
        ),
        title: Text(
          item.name ?? 'Unknown Item',
          style: const TextStyle(fontWeight: FontWeight.bold),
        ),
        subtitle: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text("${'type'.tr()}: ${item.itemType}"),
            Text("${'warehouse'.tr()}: ${item.warehouseName ?? 'Default'}"),
          ],
        ),
        trailing: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          crossAxisAlignment: CrossAxisAlignment.end,
          children: [
            Text(
              '${item.quantity} ${item.unit}',
              style: TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 16,
                color: isLowStock ? Colors.red : Colors.black,
              ),
            ),
            if (isLowStock)
              Text(
                'low_stock'.tr(),
                style: const TextStyle(color: Colors.red, fontSize: 10),
              ),
          ],
        ),
        onTap: () {
          // Show details
        },
      ),
    );
  }
}
