import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../models/sales_order.dart';

class SalesOrderProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  
  bool _isLoading = false;
  String? _error;
  List<SalesOrder> _orders = [];
  int _currentPage = 1;
  int _lastPage = 1;

  bool get isLoading => _isLoading;
  String? get error => _error;
  List<SalesOrder> get orders => _orders;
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
      final queryParams = <String, String>{
        'page': _currentPage.toString(),
        'include': 'customer',
      };

      final response = await _api.get('sales-orders', queryParams: queryParams);
      final data = response['data'] as List;
      _orders.addAll(data.map((e) => SalesOrder.fromJson(e)).toList());
      _lastPage = response['meta']?['last_page'] ?? 1;
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> createOrder(SalesOrder order) async {
    _isLoading = true;
    notifyListeners();
    try {
      await _api.post('sales-orders', body: order.toJson());
      await loadOrders(refresh: true);
    } catch (e) {
      _error = e.toString();
      rethrow;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<bool> convertToInvoice(int orderId) async {
    _isLoading = true;
    notifyListeners();
    try {
      await _api.post('sales-orders/$orderId/convert-to-invoice');
      await loadOrders(refresh: true);
      return true;
    } catch (e) {
      _error = e.toString();
      return false;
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
