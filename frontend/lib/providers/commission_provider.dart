import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../models/commission.dart';

class CommissionProvider with ChangeNotifier {
  final ApiService _api = ApiService();

  bool _isLoading = false;
  String? _error;
  List<CommissionRule> _rules = [];
  List<CommissionEarned> _commissions = [];

  bool get isLoading => _isLoading;
  String? get error => _error;
  List<CommissionRule> get rules => _rules;
  List<CommissionEarned> get commissions => _commissions;

  Future<void> loadRules() async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final response = await _api.get('commission-rules');
      final data = response['data'] as List;
      _rules = data.map((e) => CommissionRule.fromJson(e)).toList();
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> loadCommissions() async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final response = await _api.get('commissions-earned', queryParams: {'include': 'user,invoice'});
      final data = response['data'] as List;
      _commissions = data.map((e) => CommissionEarned.fromJson(e)).toList();
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<bool> createRule(Map<String, dynamic> data) async {
    try {
      await _api.post('commission-rules', body: data);
      await loadRules();
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    }
  }

  Future<bool> deleteRule(int id) async {
    try {
      await _api.delete('commission-rules/$id');
      _rules.removeWhere((r) => r.id == id);
      notifyListeners();
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    }
  }
}
