import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../models/invoice.dart';


class InvoiceProvider with ChangeNotifier {
  final ApiService _api = ApiService();

  bool _isLoading = false;
  String? _error;
  List<Invoice> _invoices = [];
  int _currentPage = 1;
  int _lastPage = 1;
  String? _statusFilter;

  // Single invoice detail handling
  Invoice? _selectedInvoice;

  bool get isLoading => _isLoading;
  String? get error => _error;
  List<Invoice> get invoices => _invoices;
  int get currentPage => _currentPage;
  int get lastPage => _lastPage;
  Invoice? get selectedInvoice => _selectedInvoice;

  void filterByStatus(String? status) {
    _statusFilter = status;
    loadInvoices(refresh: true);
  }

  Future<void> loadInvoices({bool refresh = false}) async {
    if (refresh) {
      _currentPage = 1;
      _invoices = [];
    }

    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final queryParams = <String, String>{
        'page': _currentPage.toString(),
        'include': 'customer',
        'sort': '-id',
      };
      if (_statusFilter != null) {
        queryParams['filter[status]'] = _statusFilter!;
      }
      final response = await _api.get('invoices', queryParams: queryParams);
      final data = response['data'] as List;
      if (refresh || _currentPage == 1) {
        _invoices = data.map((e) => Invoice.fromJson(e)).toList();
      } else {
        _invoices.addAll(data.map((e) => Invoice.fromJson(e)));
      }
      _lastPage = response['meta']?['last_page'] ?? 1;
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> loadInvoice(int id) async {
    _isLoading = true;
    _error = null;
    notifyListeners();
    try {
      final response = await _api.get('invoices/$id', queryParams: {'include': 'customer,items,payments'});
      _selectedInvoice = Invoice.fromJson(response['data']);
    } catch (e) {
      _error = e.toString();
    }
    _isLoading = false;
    notifyListeners();
  }

  void clearSelection() {
    _selectedInvoice = null;
    notifyListeners();
  }

  Future<bool> recordPayment(int invoiceId, Map<String, dynamic> data) async {
    try {
      await _api.post('invoices/$invoiceId/record-payment', body: data);
      await loadInvoice(invoiceId);
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    }
  }

  void loadNextPage() {
    if (_currentPage < _lastPage) {
      _currentPage++;
      loadInvoices();
    }
  }
}
