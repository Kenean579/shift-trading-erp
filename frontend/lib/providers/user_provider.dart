import 'package:flutter/material.dart';
import '../services/api_service.dart';

class UserProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  
  bool _isLoading = false;
  String? _error;
  List<Map<String, dynamic>> _users = [];

  bool get isLoading => _isLoading;
  String? get error => _error;
  List<Map<String, dynamic>> get users => _users;

  Future<void> loadUsers() async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final response = await _api.get('users');
      _users = List<Map<String, dynamic>>.from(response['data'] ?? []);
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> createUser(Map<String, dynamic> data) async {
    try {
      await _api.post('users', body: data);
      await loadUsers();
    } catch (e) {
      rethrow;
    }
  }

  Future<void> deleteUser(int id) async {
    try {
      await _api.delete('users/$id');
      _users.removeWhere((u) => u['id'] == id);
      notifyListeners();
    } catch (e) {
      rethrow;
    }
  }
}
