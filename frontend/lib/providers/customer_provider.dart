import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../models/customer.dart';

class CustomerProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  
  bool _isLoading = false;
  String? _error;
  List<Customer> _customers = [];
  int _currentPage = 1;
  int _lastPage = 1;
  String _search = '';

  bool get isLoading => _isLoading;
  String? get error => _error;
  List<Customer> get customers => _customers;
  int get currentPage => _currentPage;
  int get lastPage => _lastPage;

  Future<void> loadCustomers({bool refresh = false}) async {
    if (refresh) {
      _currentPage = 1;
      _customers = [];
    }

    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final queryParams = <String, String>{
        'page': _currentPage.toString(),
      };
      if (_search.isNotEmpty) {
        queryParams['filter[name]'] = _search;
      }

      final response = await _api.get('customers', queryParams: queryParams);
      final data = response['data'] as List;
      _customers.addAll(data.map((e) => Customer.fromJson(e)).toList());
      _lastPage = response['meta']?['last_page'] ?? 1;
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> createCustomer(Map<String, dynamic> data) async {
    try {
      await _api.post('customers', body: data);
      await loadCustomers(refresh: true);
    } catch (e) {
      rethrow;
    }
  }

  void setSearch(String value) {
    _search = value;
    loadCustomers(refresh: true);
  }

  void loadNextPage() {
    if (_currentPage < _lastPage) {
      _currentPage++;
      loadCustomers();
    }
  }
}
