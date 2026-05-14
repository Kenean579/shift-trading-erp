import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../providers/purchase_order_provider.dart';
import '../../providers/supplier_provider.dart';
import '../../providers/product_provider.dart';

class PurchaseFormScreen extends StatefulWidget {
  const PurchaseFormScreen({super.key});

  @override
  State<PurchaseFormScreen> createState() => _PurchaseFormScreenState();
}

class _PurchaseFormScreenState extends State<PurchaseFormScreen> {
  final _formKey = GlobalKey<FormState>();
  int? _selectedSupplierId;
  final List<Map<String, dynamic>> _items = [];
  final DateTime _orderDate = DateTime.now();

  @override
  void initState() {
    super.initState();
    context.read<SupplierProvider>().loadSuppliers();
    context.read<ProductProvider>().loadProducts();
  }

  void _addItem() {
    setState(() {
      _items.add({
        'product_id': null,
        'quantity': 1.0,
        'unit_id': 1, // Default unit
        'unit_price': 0.0,
      });
    });
  }

  void _removeItem(int index) {
    setState(() {
      _items.removeAt(index);
    });
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate() || _selectedSupplierId == null || _items.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('error'.tr()), backgroundColor: Colors.red),
      );
      return;
    }

    try {
      final data = {
        'supplier_id': _selectedSupplierId,
        'order_date': _orderDate.toIso8601String().split('T')[0],
        'currency': 'ETB',
        'exchange_rate_to_base': 1.0,
        'items': _items.map((e) => {
          'product_id': e['product_id'],
          'quantity': e['quantity'],
          'unit_id': e['unit_id'],
          'unit_price': e['unit_price'],
          'line_total': e['quantity'] * e['unit_price'],
        }).toList(),
      };

      await context.read<PurchaseOrderProvider>().createOrder(data);
      if (!mounted) return;
      Navigator.pop(context);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('purchase_saved'.tr()), backgroundColor: Colors.green),
      );
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(e.toString()), backgroundColor: Colors.red),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final suppliers = context.watch<SupplierProvider>().suppliers;
    final products = context.watch<ProductProvider>().products;

    return Scaffold(
      appBar: AppBar(
        title: Text('new_purchase'.tr()),
      ),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            // Supplier Selection
            DropdownButtonFormField<int>(
              decoration: InputDecoration(labelText: 'supplier'.tr()),
              initialValue: _selectedSupplierId,
              items: suppliers.map((s) => DropdownMenuItem(
                value: s.id,
                child: Text(s.name),
              )).toList(),
              onChanged: (val) => setState(() => _selectedSupplierId = val),
              validator: (val) => val == null ? 'select_supplier'.tr() : null,
            ),
            const SizedBox(height: 24),
            
            Text('items'.tr(), style: Theme.of(context).textTheme.titleLarge),
            const Divider(),
            
            ...List.generate(_items.length, (index) {
              final item = _items[index];
              return Card(
                margin: const EdgeInsets.only(bottom: 12),
                child: Padding(
                  padding: const EdgeInsets.all(12),
                  child: Column(
                    children: [
                      Row(
                        children: [
                          Expanded(
                            child: DropdownButtonFormField<int>(
                              decoration: InputDecoration(labelText: 'product'.tr()),
                              initialValue: item['product_id'],
                              items: products.map((p) => DropdownMenuItem(
                                value: p.id,
                                child: Text(p.name),
                              )).toList(),
                              onChanged: (val) => setState(() => item['product_id'] = val),
                            ),
                          ),
                          IconButton(
                            icon: const Icon(Icons.delete, color: Colors.red),
                            onPressed: () => _removeItem(index),
                          ),
                        ],
                      ),
                      Row(
                        children: [
                          Expanded(
                            child: TextFormField(
                              decoration: InputDecoration(labelText: 'quantity'.tr()),
                              keyboardType: TextInputType.number,
                              initialValue: item['quantity'].toString(),
                              onChanged: (val) => item['quantity'] = double.tryParse(val) ?? 0.0,
                            ),
                          ),
                          const SizedBox(width: 12),
                          Expanded(
                            child: TextFormField(
                              decoration: InputDecoration(labelText: 'unit_price'.tr()),
                              keyboardType: TextInputType.number,
                              initialValue: item['unit_price'].toString(),
                              onChanged: (val) => item['unit_price'] = double.tryParse(val) ?? 0.0,
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              );
            }),
            
            OutlinedButton.icon(
              onPressed: _addItem,
              icon: const Icon(Icons.add),
              label: Text('add_item'.tr()),
            ),
            const SizedBox(height: 80),
          ],
        ),
      ),
      bottomSheet: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Theme.of(context).cardColor,
          boxShadow: const [BoxShadow(color: Colors.black12, blurRadius: 4)],
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text('total'.tr(), style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                Text(
                  '${_items.fold<double>(0, (prev, e) => prev + (e['quantity'] * e['unit_price']))} ETB',
                  style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: Theme.of(context).primaryColor),
                ),
              ],
            ),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              height: 56,
              child: ElevatedButton(
                onPressed: context.watch<PurchaseOrderProvider>().isLoading ? null : _save,
                style: ElevatedButton.styleFrom(
                  backgroundColor: Theme.of(context).primaryColor,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                ),
                child: context.watch<PurchaseOrderProvider>().isLoading 
                  ? const CircularProgressIndicator(color: Colors.white)
                  : Text('save_purchase'.tr(), style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
