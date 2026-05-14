import 'dart:io';
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../providers/expense_provider.dart';
import '../../providers/purchase_order_provider.dart';
import '../../widgets/receipt_camera.dart';

class ExpenseFormScreen extends StatefulWidget {
  const ExpenseFormScreen({super.key});

  @override
  State<ExpenseFormScreen> createState() => _ExpenseFormScreenState();
}

class _ExpenseFormScreenState extends State<ExpenseFormScreen> {
  final _formKey = GlobalKey<FormState>();
  final _amountController = TextEditingController();
  final _descriptionController = TextEditingController();
  
  String? _selectedCategory;
  int? _linkedPurchaseId;
  File? _receiptImage;

  final List<String> _categories = [
    'transport',
    'labor',
    'loading',
    'bagging',
    'warehouse',
    'other',
  ];

  @override
  void initState() {
    super.initState();
    context.read<PurchaseOrderProvider>().loadOrders();
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate() || _selectedCategory == null) {
      return;
    }

    try {
      final data = {
        'amount': double.parse(_amountController.text),
        'description': _descriptionController.text,
        'category_name': _selectedCategory,
        'expense_date': DateTime.now().toIso8601String().split('T')[0],
        'linked_transaction_type': _linkedPurchaseId != null ? 'PurchaseOrder' : null,
        'linked_transaction_id': _linkedPurchaseId,
      };
      
      if (_receiptImage != null) {
        debugPrint('Image captured: ${_receiptImage!.path}');
      }

      // In a real app, we would upload the image first and get a file_id
      // For now, we'll just send the data
      await context.read<ExpenseProvider>().createExpense(data);
      if (!mounted) return;
      Navigator.pop(context);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('expense_saved'.tr()), backgroundColor: Colors.green),
      );
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(e.toString()), backgroundColor: Colors.red),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final purchases = context.watch<PurchaseOrderProvider>().orders;

    return Scaffold(
      appBar: AppBar(
        title: Text('new_expense'.tr()),
        actions: [
          IconButton(icon: const Icon(Icons.check), onPressed: _save),
        ],
      ),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            DropdownButtonFormField<String>(
              decoration: InputDecoration(labelText: 'expense_category'.tr()),
              initialValue: _selectedCategory,
              items: _categories.map((c) => DropdownMenuItem(
                value: c,
                child: Text(c.tr()),
              )).toList(),
              onChanged: (val) => setState(() => _selectedCategory = val),
              validator: (val) => val == null ? 'select_category'.tr() : null,
            ),
            const SizedBox(height: 16),
            TextFormField(
              controller: _amountController,
              decoration: InputDecoration(labelText: 'expense_amount'.tr(), suffixText: 'ETB'),
              keyboardType: TextInputType.number,
              validator: (val) => val == null || val.isEmpty ? 'error'.tr() : null,
            ),
            const SizedBox(height: 16),
            TextFormField(
              controller: _descriptionController,
              decoration: InputDecoration(labelText: 'expense_description'.tr()),
              maxLines: 2,
            ),
            const SizedBox(height: 16),
            DropdownButtonFormField<int>(
              decoration: InputDecoration(labelText: 'link_to_purchase'.tr()),
              initialValue: _linkedPurchaseId,
              items: [
                const DropdownMenuItem(value: null, child: Text('None')),
                ...purchases.map((p) => DropdownMenuItem(
                  value: p['id'],
                  child: Text("${'order_number'.tr()}: ${p['order_number']}"),
                )),
              ],
              onChanged: (val) => setState(() => _linkedPurchaseId = val),
            ),
            const SizedBox(height: 24),
            Text('receipt_photo'.tr(), style: Theme.of(context).textTheme.titleLarge),
            const SizedBox(height: 8),
            ReceiptCamera(onImageSelected: (image) => setState(() => _receiptImage = image)),
            const SizedBox(height: 40),
            ElevatedButton(
              onPressed: _save,
              child: Text('save_expense'.tr()),
            ),
          ],
        ),
      ),
    );
  }
}
