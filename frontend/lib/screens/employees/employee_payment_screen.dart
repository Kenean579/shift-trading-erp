import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../providers/employee_provider.dart';
import '../../providers/purchase_order_provider.dart';
import '../../models/employee.dart';
import '../../models/employee_payment.dart';

class EmployeePaymentScreen extends StatefulWidget {
  final Employee employee;
  const EmployeePaymentScreen({super.key, required this.employee});

  @override
  State<EmployeePaymentScreen> createState() => _EmployeePaymentScreenState();
}

class _EmployeePaymentScreenState extends State<EmployeePaymentScreen> {
  final _formKey = GlobalKey<FormState>();
  final _amountController = TextEditingController();
  final _daysController = TextEditingController();
  final _descController = TextEditingController();
  
  int? _linkedPurchaseId;

  @override
  void initState() {
    super.initState();
    if (widget.employee.employeeType == 'daily') {
      context.read<PurchaseOrderProvider>().loadOrders();
    }
    // Set default amount based on salary/rate
    if (widget.employee.employeeType == 'permanent') {
      _amountController.text = widget.employee.monthlySalary?.toString() ?? '';
    } else {
      _amountController.text = widget.employee.dailyRate?.toString() ?? '';
      _daysController.text = '1';
    }
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;

    try {
      final payment = EmployeePayment(
        employeeId: widget.employee.id!,
        amount: double.parse(_amountController.text),
        paymentDate: DateTime.now(),
        daysWorked: int.tryParse(_daysController.text),
        workDescription: _descController.text,
        linkedPurchaseId: _linkedPurchaseId,
      );

      await context.read<EmployeeProvider>().recordPayment(payment);
      if (!mounted) return;
      Navigator.pop(context);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('employee_payment_saved'.tr()), backgroundColor: Colors.green),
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
        title: Text('new_employee_payment'.tr()),
      ),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            ListTile(
              leading: const Icon(Icons.person),
              title: Text(widget.employee.name),
              subtitle: Text(widget.employee.employeeType.tr()),
              tileColor: Theme.of(context).colorScheme.surfaceContainerHighest,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            ),
            const SizedBox(height: 24),
            if (widget.employee.employeeType != 'permanent')
              TextFormField(
                controller: _daysController,
                decoration: InputDecoration(labelText: 'days_worked'.tr()),
                keyboardType: TextInputType.number,
                onChanged: (val) {
                  final days = double.tryParse(val) ?? 0;
                  final rate = widget.employee.dailyRate ?? 0;
                  _amountController.text = (days * rate).toString();
                },
              ),
            const SizedBox(height: 16),
            TextFormField(
              controller: _amountController,
              decoration: InputDecoration(labelText: 'total_payment'.tr(), suffixText: 'ETB'),
              keyboardType: TextInputType.number,
              validator: (val) => val == null || val.isEmpty ? 'error'.tr() : null,
            ),
            const SizedBox(height: 16),
            TextFormField(
              controller: _descController,
              decoration: InputDecoration(labelText: 'work_description'.tr()),
              maxLines: 2,
            ),
            const SizedBox(height: 16),
            DropdownButtonFormField<String>(
              decoration: InputDecoration(labelText: 'payment_method'.tr()),
              items: ['cash', 'bank', 'mobile_money'].map((m) => DropdownMenuItem(
                value: m,
                child: Text(m.tr()),
              )).toList(),
              onChanged: (val) => setState(() {}), // Simplified for now
              validator: (val) => val == null ? 'required'.tr() : null,
            ),
            if (widget.employee.employeeType == 'daily') ...[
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
            ],
            const SizedBox(height: 40),
            ElevatedButton(
              onPressed: _save,
              child: Text('record_payment'.tr()),
            ),
          ],
        ),
      ),
    );
  }
}
