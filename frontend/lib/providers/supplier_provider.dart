import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../models/supplier.dart';

class SupplierProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  
  bool _isLoading = false;
  String? _error;
  List<Supplier> _suppliers = [];
  int _currentPage = 1;
  int _lastPage = 1;

  bool get isLoading => _isLoading;
  String? get error => _error;
  List<Supplier> get suppliers => _suppliers;
  int get currentPage => _currentPage;
  int get lastPage => _lastPage;

  Future<void> loadSuppliers({bool refresh = false}) async {
    if (refresh) {
      _currentPage = 1;
      _suppliers = [];
    }

    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final queryParams = {
        'page': _currentPage.toString(),
      };

      final response = await _api.get('suppliers', queryParams: queryParams);
      final data = response['data'] as List;
      _suppliers.addAll(data.map((e) => Supplier.fromJson(e)).toList());
      _lastPage = response['meta']?['last_page'] ?? 1;
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> createSupplier(Supplier supplier) async {
    _isLoading = true;
    notifyListeners();
    try {
      await _api.post('suppliers', body: supplier.toJson());
      await loadSuppliers(refresh: true);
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
      loadSuppliers();
    }
  }
}
