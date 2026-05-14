// TIER-1 REFACOR - FIXED PRODUCTID ERRORS
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../models/sales_order.dart';
import '../../models/customer.dart';
import '../../models/product.dart';
import '../../providers/sales_order_provider.dart';
import '../../providers/customer_provider.dart';
import '../../providers/product_provider.dart';

class SalesOrderFormScreen extends StatefulWidget {
  const SalesOrderFormScreen({super.key});

  @override
  State<SalesOrderFormScreen> createState() => _SalesOrderFormScreenState();
}

class _SalesOrderFormScreenState extends State<SalesOrderFormScreen> {
  Customer? _selectedCustomer;
  final List<SalesOrderItem> _items = [];
  bool _isSaving = false;

  double get _totalAmount => _items.fold(0, (sum, item) => sum + item.subtotal);

  void _addItem(Product product) {
    setState(() {
      // Check if product already exists
      final existingIndex = _items.indexWhere((item) => item.itemId == product.id! && item.itemType == 'Product');
      if (existingIndex != -1) {
        final existingItem = _items[existingIndex];
        _items[existingIndex] = SalesOrderItem(
          itemType: 'Product',
          itemId: product.id!,
          name: product.name,
          quantity: existingItem.quantity + 1,
          unitPrice: product.price,
          subtotal: (existingItem.quantity + 1) * product.price,
        );
      } else {
        _items.add(SalesOrderItem(
          itemType: 'Product',
          itemId: product.id!,
          name: product.name,
          quantity: 1,
          unitPrice: product.price,
          subtotal: product.price,
        ));
      }
    });
  }

  void _removeItem(int index) {
    setState(() {
      _items.removeAt(index);
    });
  }

  Future<void> _submit() async {
    if (_selectedCustomer == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('select_customer'.tr())),
      );
      return;
    }
    if (_items.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('add_items'.tr())),
      );
      return;
    }

    setState(() => _isSaving = true);

    final SalesOrder order = SalesOrder(
      customerId: _selectedCustomer!.id,
      totalAmount: _totalAmount,
      status: 'pending',
      orderDate: DateTime.now(),
      items: _items,
    );

    try {
      await context.read<SalesOrderProvider>().createOrder(order);
      if (!mounted) return;
      Navigator.pop(context);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('success'.tr()), backgroundColor: Colors.green),
      );
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString()), backgroundColor: Colors.red),
        );
      }
    } finally {
      if (mounted) setState(() => _isSaving = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('new_sale'.tr()),
      ),
      body: Column(
        children: [
          // Step 1: Customer Selection
          _buildCustomerSelector(),
          
          const Divider(),
          
          // Step 2: Item List Header
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text('add_items'.tr(), style: Theme.of(context).textTheme.titleMedium),
                IconButton(
                  icon: const Icon(Icons.add_circle_outline, color: Colors.green),
                  onPressed: _showProductPicker,
                ),
              ],
            ),
          ),
          
          // Step 3: Items List
          Expanded(
            child: _items.isEmpty
                ? Center(child: Text('no_data'.tr()))
                : ListView.builder(
                    itemCount: _items.length,
                    itemBuilder: (context, index) {
                      final item = _items[index];
                      return ListTile(
                        title: Text(item.name ?? ''),
                        subtitle: Text('${item.quantity} x ${item.unitPrice} ETB'),
                        trailing: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            Text(
                              '${item.subtotal} ETB',
                              style: const TextStyle(fontWeight: FontWeight.bold),
                            ),
                            IconButton(
                              icon: const Icon(Icons.remove_circle_outline, color: Colors.red),
                              onPressed: () => _removeItem(index),
                            ),
                          ],
                        ),
                      );
                    },
                  ),
          ),
          
          // Step 4: Summary Footer
          _buildSummaryFooter(),
        ],
      ),
    );
  }

  Widget _buildCustomerSelector() {
    return ListTile(
      leading: const Icon(Icons.person_outline),
      title: Text(_selectedCustomer?.name ?? 'select_customer'.tr()),
      subtitle: _selectedCustomer != null ? Text(_selectedCustomer!.phone) : null,
      trailing: const Icon(Icons.search),
      onTap: _showCustomerPicker,
    );
  }

  Widget _buildSummaryFooter() {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Theme.of(context).colorScheme.surfaceContainerHighest,
        borderRadius: const BorderRadius.vertical(top: Radius.circular(24)),
      ),
      child: Column(
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text('total'.tr(), style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
              Text(
                '$_totalAmount ETB',
                style: TextStyle(
                  fontSize: 22,
                  fontWeight: FontWeight.bold,
                  color: Theme.of(context).colorScheme.primary,
                ),
              ),
            ],
          ),
          const SizedBox(height: 16),
          ElevatedButton(
            onPressed: _isSaving ? null : _submit,
            child: _isSaving
                ? const CircularProgressIndicator(color: Colors.white)
                : Text('create_order'.tr()),
          ),
        ],
      ),
    );
  }

  void _showCustomerPicker() {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      builder: (context) => DraggableScrollableSheet(
        initialChildSize: 0.7,
        maxChildSize: 0.9,
        expand: false,
        builder: (context, scrollController) => Column(
          children: [
            Padding(
              padding: const EdgeInsets.all(16),
              child: Text('select_customer'.tr(), style: Theme.of(context).textTheme.titleLarge),
            ),
            Expanded(
              child: Consumer<CustomerProvider>(
                builder: (context, provider, _) {
                  return ListView.builder(
                    controller: scrollController,
                    itemCount: provider.customers.length,
                    itemBuilder: (context, index) {
                      final customer = provider.customers[index];
                      return ListTile(
                        title: Text(customer.name),
                        onTap: () {
                          setState(() => _selectedCustomer = customer);
                          Navigator.pop(context);
                        },
                      );
                    },
                  );
                },
              ),
            ),
          ],
        ),
      ),
    );
  }

  void _showProductPicker() {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      builder: (context) => DraggableScrollableSheet(
        initialChildSize: 0.7,
        maxChildSize: 0.9,
        expand: false,
        builder: (context, scrollController) => Column(
          children: [
            Padding(
              padding: const EdgeInsets.all(16),
              child: Text('select_product'.tr(), style: Theme.of(context).textTheme.titleLarge),
            ),
            Expanded(
              child: Consumer<ProductProvider>(
                builder: (context, provider, _) {
                  return ListView.builder(
                    controller: scrollController,
                    itemCount: provider.products.length,
                    itemBuilder: (context, index) {
                      final product = provider.products[index];
                      return ListTile(
                        title: Text(product.name),
                        subtitle: Text('${product.price} ETB'),
                        trailing: const Icon(Icons.add_circle_outline),
                        onTap: () {
                          _addItem(product);
                          Navigator.pop(context);
                        },
                      );
                    },
                  );
                },
              ),
            ),
          ],
        ),
      ),
    );
  }
}
