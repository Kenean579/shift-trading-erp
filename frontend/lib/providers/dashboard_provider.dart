import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../models/dashboard.dart';

class DashboardProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  
  bool _isLoading = false;
  String? _error;
  DashboardData? _kpis;

  bool get isLoading => _isLoading;
  String? get error => _error;
  DashboardData? get kpis => _kpis;

  Future<void> loadDashboard() async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final response = await _api.get('dashboard');
      _kpis = DashboardData.fromJson(response['data'] ?? {});
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }
}
