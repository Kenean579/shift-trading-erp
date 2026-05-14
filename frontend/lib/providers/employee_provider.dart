import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../models/employee.dart';
import '../models/employee_payment.dart';

class EmployeeProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  
  bool _isLoading = false;
  String? _error;
  List<Employee> _employees = [];
  List<EmployeePayment> _payments = [];

  bool get isLoading => _isLoading;
  String? get error => _error;
  List<Employee> get employees => _employees;
  List<EmployeePayment> get payments => _payments;

  Future<void> loadEmployees({String? type, bool? isActive}) async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final queryParams = <String, String>{};
      if (type != null) queryParams['type'] = type;
      if (isActive != null) queryParams['is_active'] = isActive.toString();

      final response = await _api.get('employees', queryParams: queryParams);
      final data = response['data'] as List;
      _employees = data.map((e) => Employee.fromJson(e)).toList();
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> createEmployee(Employee employee) async {
    _isLoading = true;
    notifyListeners();
    try {
      await _api.post('employees', body: employee.toJson());
      await loadEmployees();
    } catch (e) {
      _error = e.toString();
      rethrow;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> recordPayment(EmployeePayment payment) async {
    _isLoading = true;
    notifyListeners();
    try {
      await _api.post('employee-payments', body: payment.toJson());
    } catch (e) {
      _error = e.toString();
      rethrow;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> loadPayments({int? employeeId}) async {
    _isLoading = true;
    notifyListeners();
    try {
      final queryParams = <String, String>{};
      if (employeeId != null) queryParams['employee_id'] = employeeId.toString();

      final response = await _api.get('employee-payments', queryParams: queryParams);
      final data = response['data'] as List;
      _payments = data.map((e) => EmployeePayment.fromJson(e)).toList();
    } catch (e) {
      _error = e.toString();
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }
}
