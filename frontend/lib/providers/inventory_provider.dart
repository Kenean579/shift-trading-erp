import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../models/stock_item.dart';

class InventoryProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  
  bool _isLoading = false;
  String? _error;
  List<StockItem> _stockItems = [];
  int _currentPage = 1;
  int _lastPage = 1;

  bool get isLoading => _isLoading;
  String? get error => _error;
  List<StockItem> get stockItems => _stockItems;
  int get currentPage => _currentPage;
  int get lastPage => _lastPage;

  Future<void> loadStock({bool refresh = false}) async {
    if (refresh) {
      _currentPage = 1;
      _stockItems = [];
    }

    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final queryParams = {
        'page': _currentPage.toString(),
        'include': 'product,warehouse',
      };

      final response = await _api.get('stock-items', queryParams: queryParams);
      final data = response['data'] as List;
      _stockItems.addAll(data.map((e) => StockItem.fromJson(e)).toList());
      _lastPage = response['meta']?['last_page'] ?? 1;
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> adjustStock(Map<String, dynamic> adjustmentData) async {
    _isLoading = true;
    notifyListeners();
    try {
      await _api.post('inventory-adjustments', body: adjustmentData);
      await loadStock(refresh: true);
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
      loadStock();
    }
  }
}
