import 'package:flutter/material.dart';
import '../services/api_service.dart';

class ExpenseProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  
  bool _isLoading = false;
  String? _error;
  List<Map<String, dynamic>> _expenses = [];

  bool get isLoading => _isLoading;
  String? get error => _error;
  List<Map<String, dynamic>> get expenses => _expenses;

  Future<void> loadExpenses() async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final response = await _api.get('expenses');
      final data = response['data'] as List;
      _expenses = data.map((e) => Map<String, dynamic>.from(e)).toList();
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> createExpense(Map<String, dynamic> data) async {
    try {
      await _api.post('expenses', body: data);
      await loadExpenses();
    } catch (e) {
      rethrow;
    }
  }
}
