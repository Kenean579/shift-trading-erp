import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../services/api_service.dart';
import '../models/product.dart';

class ProductProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  
  bool _isLoading = false;
  String? _error;
  List<Product> _products = [];
  int _currentPage = 1;
  int _lastPage = 1;
  String _search = '';
  String _sort = 'name';

  bool get isLoading => _isLoading;
  String? get error => _error;
  List<Product> get products => _products;
  int get currentPage => _currentPage;
  int get lastPage => _lastPage;
  String get search => _search;
  String get sort => _sort;

  Future<void> loadProducts({bool refresh = false}) async {
    if (refresh) {
      _currentPage = 1;
      _products = [];
    }

    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final queryParams = <String, String>{
        'page': _currentPage.toString(),
        'sort': _sort,
      };
      if (_search.isNotEmpty) {
        queryParams['filter[name]'] = _search;
      }

      final response = await _api.get('products', queryParams: queryParams);
      final data = response['data'] as List;
      _products.addAll(data.map((e) => Product.fromJson(e)).toList());
      _lastPage = response['meta']?['last_page'] ?? 1;

      // Save to cache
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('cached_products', jsonEncode(_products.map((e) => e.toJson()).toList()));
    } catch (e) {
      _error = e.toString();
      // Try to load from cache on error
      final prefs = await SharedPreferences.getInstance();
      final cached = prefs.getString('cached_products');
      if (cached != null) {
        _products = (jsonDecode(cached) as List).map((e) => Product.fromJson(e)).toList();
      }
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> createProduct(Product product) async {
    try {
      await _api.post('products', body: product.toJson());
      await loadProducts(refresh: true);
    } catch (e) {
      rethrow;
    }
  }

  Future<void> deleteProduct(int id) async {
    try {
      await _api.delete('products/$id');
      await loadProducts(refresh: true);
    } catch (e) {
      rethrow;
    }
  }

  void setSearch(String value) {
    _search = value;
    loadProducts(refresh: true);
  }

  void setSort(String value) {
    _sort = value;
    loadProducts(refresh: true);
  }

  void loadNextPage() {
    if (_currentPage < _lastPage && !_isLoading) {
      _currentPage++;
      loadProducts();
    }
  }

  void clearError() {
    _error = null;
    notifyListeners();
  }
}
