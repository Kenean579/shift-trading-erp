import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../providers/employee_provider.dart';
import '../../models/employee.dart';

class EmployeeFormScreen extends StatefulWidget {
  final Employee? employee;
  const EmployeeFormScreen({super.key, this.employee});

  @override
  State<EmployeeFormScreen> createState() => _EmployeeFormScreenState();
}

class _EmployeeFormScreenState extends State<EmployeeFormScreen> {
  final _formKey = GlobalKey<FormState>();
  late TextEditingController _nameController;
  late TextEditingController _phoneController;
  late TextEditingController _positionController;
  late TextEditingController _salaryController;
  late TextEditingController _rateController;
  
  String _employeeType = 'permanent';

  @override
  void initState() {
    super.initState();
    _nameController = TextEditingController(text: widget.employee?.name);
    _phoneController = TextEditingController(text: widget.employee?.phone);
    _positionController = TextEditingController(text: widget.employee?.position);
    _salaryController = TextEditingController(text: widget.employee?.monthlySalary?.toString());
    _rateController = TextEditingController(text: widget.employee?.dailyRate?.toString());
    if (widget.employee != null) {
      _employeeType = widget.employee!.employeeType;
    }
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;

    try {
      final employee = Employee(
        id: widget.employee?.id,
        name: _nameController.text,
        phone: _phoneController.text,
        employeeType: _employeeType,
        position: _positionController.text,
        monthlySalary: double.tryParse(_salaryController.text),
        dailyRate: double.tryParse(_rateController.text),
        joinDate: DateTime.now(),
      );

      await context.read<EmployeeProvider>().createEmployee(employee);
      if (!mounted) return;
      Navigator.pop(context);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('employee_saved'.tr()), backgroundColor: Colors.green),
      );
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(e.toString()), backgroundColor: Colors.red),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(widget.employee == null ? 'add_employee'.tr() : 'edit'.tr()),
        actions: [
          IconButton(icon: const Icon(Icons.check), onPressed: _save),
        ],
      ),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            TextFormField(
              controller: _nameController,
              decoration: InputDecoration(labelText: 'employee_name'.tr()),
              validator: (val) => val == null || val.isEmpty ? 'error'.tr() : null,
            ),
            const SizedBox(height: 16),
            TextFormField(
              controller: _phoneController,
              decoration: InputDecoration(labelText: 'employee_phone'.tr()),
              keyboardType: TextInputType.phone,
            ),
            const SizedBox(height: 16),
            DropdownButtonFormField<String>(
              decoration: InputDecoration(labelText: 'employee_type'.tr()),
              initialValue: _employeeType,
              items: [
                DropdownMenuItem(value: 'permanent', child: Text('permanent'.tr())),
                DropdownMenuItem(value: 'temporary', child: Text('temporary'.tr())),
                DropdownMenuItem(value: 'daily', child: Text('daily'.tr())),
              ],
              onChanged: (val) => setState(() => _employeeType = val!),
            ),
            const SizedBox(height: 16),
            TextFormField(
              controller: _positionController,
              decoration: InputDecoration(labelText: 'position'.tr()),
            ),
            const SizedBox(height: 16),
            if (_employeeType == 'permanent')
              TextFormField(
                controller: _salaryController,
                decoration: InputDecoration(labelText: 'monthly_salary'.tr(), suffixText: 'ETB'),
                keyboardType: TextInputType.number,
              )
            else
              TextFormField(
                controller: _rateController,
                decoration: InputDecoration(labelText: 'daily_rate'.tr(), suffixText: 'ETB'),
                keyboardType: TextInputType.number,
              ),
            const SizedBox(height: 40),
            ElevatedButton(
              onPressed: _save,
              child: Text('save'.tr()),
            ),
          ],
        ),
      ),
    );
  }
}
