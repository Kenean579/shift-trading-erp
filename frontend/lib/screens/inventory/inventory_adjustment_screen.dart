import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../providers/inventory_provider.dart';
import '../../models/stock_item.dart';

class InventoryAdjustmentScreen extends StatefulWidget {
  final StockItem? item;

  const InventoryAdjustmentScreen({super.key, this.item});

  @override
  State<InventoryAdjustmentScreen> createState() => _InventoryAdjustmentScreenState();
}

class _InventoryAdjustmentScreenState extends State<InventoryAdjustmentScreen> {
  final _formKey = GlobalKey<FormState>();
  final _quantityController = TextEditingController();
  final _notesController = TextEditingController();
  String _adjustmentType = 'addition'; // addition, subtraction, set
  int? _selectedStockItemId;

  @override
  void initState() {
    super.initState();
    if (widget.item != null) {
      _selectedStockItemId = widget.item!.id;
    }
  }

  @override
  Widget build(BuildContext context) {
    final inventoryProvider = context.watch<InventoryProvider>();

    return Scaffold(
      appBar: AppBar(
        title: Text('inventory_adjustment'.tr()),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              if (widget.item == null) ...[
                Text('select_item'.tr(), style: const TextStyle(fontWeight: FontWeight.bold)),
                const SizedBox(height: 8),
                DropdownButtonFormField<int>(
                  initialValue: _selectedStockItemId,
                  items: inventoryProvider.stockItems.map((item) {
                    return DropdownMenuItem(
                      value: item.id,
                      child: Text(item.name ?? 'Unknown'),
                    );
                  }).toList(),
                  onChanged: (val) => setState(() => _selectedStockItemId = val),
                  validator: (v) => v == null ? 'required'.tr() : null,
                  decoration: const InputDecoration(border: OutlineInputBorder()),
                ),
                const SizedBox(height: 16),
              ] else ...[
                ListTile(
                  title: Text(widget.item!.name ?? 'Unknown'),
                  subtitle: Text("${'current_stock'.tr()}: ${widget.item!.quantity}"),
                  tileColor: Colors.grey.shade100,
                ),
                const SizedBox(height: 16),
              ],

              Text('adjustment_type'.tr(), style: const TextStyle(fontWeight: FontWeight.bold)),
              const SizedBox(height: 8),
              SegmentedButton<String>(
                segments: [
                  ButtonSegment(value: 'addition', label: Text('addition'.tr()), icon: const Icon(Icons.add)),
                  ButtonSegment(value: 'subtraction', label: Text('subtraction'.tr()), icon: const Icon(Icons.remove)),
                  ButtonSegment(value: 'set', label: Text('set'.tr()), icon: const Icon(Icons.edit)),
                ],
                selected: {_adjustmentType},
                onSelectionChanged: (set) => setState(() => _adjustmentType = set.first),
              ),
              const SizedBox(height: 16),

              TextFormField(
                controller: _quantityController,
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                decoration: InputDecoration(
                  labelText: 'quantity'.tr(),
                  border: const OutlineInputBorder(),
                ),
                validator: (v) => (v == null || v.isEmpty) ? 'required'.tr() : null,
              ),
              const SizedBox(height: 16),

              TextFormField(
                controller: _notesController,
                maxLines: 3,
                decoration: InputDecoration(
                  labelText: 'reason_notes'.tr(),
                  border: const OutlineInputBorder(),
                ),
              ),
              const SizedBox(height: 32),

              SizedBox(
                width: double.infinity,
                height: 50,
                child: ElevatedButton(
                  onPressed: inventoryProvider.isLoading ? null : _submit,
                  child: inventoryProvider.isLoading 
                    ? const CircularProgressIndicator(color: Colors.white)
                    : Text('save_adjustment'.tr()),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  void _submit() async {
    if (_formKey.currentState?.validate() ?? false) {
      if (_selectedStockItemId == null) return;

      final data = {
        'stock_item_id': _selectedStockItemId,
        'type': _adjustmentType,
        'quantity': double.parse(_quantityController.text),
        'reason': _notesController.text,
        'date': DateFormat('yyyy-MM-dd').format(DateTime.now()),
      };

      try {
        await context.read<InventoryProvider>().adjustStock(data);
        if (!mounted) return;
        Navigator.pop(context);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('adjustment_success'.tr())));
      } catch (e) {
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }
}
