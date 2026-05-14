import 'package:flutter/material.dart';
import '../services/api_service.dart';
import '../models/user.dart';

class AuthProvider with ChangeNotifier {
  final ApiService _api = ApiService();

  bool _isLoading = false;
  bool _isLoggedIn = false;
  User? _user;
  String? _error;

  bool get isLoading => _isLoading;
  bool get isLoggedIn => _isLoggedIn;
  User? get user => _user;
  String? get userName => _user?.name;
  String? get userEmail => _user?.email;
  String? get userRole => _user?.roles?.isNotEmpty == true ? _user!.roles!.first : null;
  List<String> get roles => _user?.roles ?? [];
  String? get error => _error;

  bool hasRole(String role) => roles.contains(role);
  bool hasPermission(String permission) => _user?.permissions?.contains(permission) ?? false;

  Future<bool> tryAutoLogin() async {
    final hasToken = await _api.hasToken();
    if (!hasToken) return false;

    try {
      final response = await _api.get('user');
      _user = User.fromJson(response['data']);
      _isLoggedIn = true;
      notifyListeners();
      return true;
    } catch (e) {
      await _api.clearToken();
      return false;
    }
  }

  Future<bool> login(String email, String password) async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final response = await _api.post('login', body: {
        'email': email,
        'password': password,
      });

      final token = response['data']?['token'] ?? response['token'];
      await _api.setToken(token);

      final userResponse = await _api.get('user');
      _user = User.fromJson(userResponse['data']);
      _isLoggedIn = true;
      _isLoading = false;
      notifyListeners();
      return true;
    } catch (e) {
      _error = e.toString();
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  Future<void> logout() async {
    try {
      await _api.post('logout');
    } catch (_) {}
    await _api.clearToken();
    _isLoggedIn = false;
    _user = null;
    notifyListeners();
  }

  void clearError() {
    _error = null;
    notifyListeners();
  }
}
