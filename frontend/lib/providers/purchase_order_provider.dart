import 'package:flutter/material.dart';
import '../services/api_service.dart';

class PurchaseOrderProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  
  bool _isLoading = false;
  String? _error;
  List<Map<String, dynamic>> _orders = [];
  int _currentPage = 1;
  int _lastPage = 1;

  bool get isLoading => _isLoading;
  String? get error => _error;
  List<Map<String, dynamic>> get orders => _orders;
  int get currentPage => _currentPage;
  int get lastPage => _lastPage;

  Future<void> loadOrders({bool refresh = false}) async {
    if (refresh) {
      _currentPage = 1;
      _orders = [];
    }

    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final queryParams = {
        'page': _currentPage.toString(),
        'include': 'supplier',
      };

      final response = await _api.get('purchase-orders', queryParams: queryParams);
      final data = response['data'] as List;
      _orders.addAll(data.map((e) => Map<String, dynamic>.from(e)).toList());
      _lastPage = response['meta']?['last_page'] ?? 1;
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> createOrder(Map<String, dynamic> data) async {
    _isLoading = true;
    notifyListeners();
    try {
      await _api.post('purchase-orders', body: data);
      await loadOrders(refresh: true);
    } catch (e) {
      _error = e.toString();
      rethrow;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  void loadNextPage() {
    if (_currentPage < _lastPage && !_isLoading) {
      _currentPage++;
      loadOrders();
    }
  }
}
