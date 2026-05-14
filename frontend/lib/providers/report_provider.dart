import 'package:flutter/material.dart';
import '../services/api_service.dart';

class ReportProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  
  bool _isLoading = false;
  String? _error;
  Map<String, dynamic> _reportData = {};

  bool get isLoading => _isLoading;
  String? get error => _error;
  Map<String, dynamic> get reportData => _reportData;
  Map<String, dynamic> get profitLoss => _reportData;

  Future<void> loadProfitLoss({required String from, required String to}) async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final response = await _api.get('reports/profit-loss', queryParams: {
        'from': from,
        'to': to,
      });
      _reportData = response['data'] ?? {};
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> loadInventoryReport() async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final response = await _api.get('reports/inventory');
      _reportData = response['data'] ?? {};
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }
}
