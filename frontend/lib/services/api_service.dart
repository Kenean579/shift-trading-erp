import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

class ApiService {
  // Use kReleaseMode to toggle between production and development URLs
  static const String baseUrl = kReleaseMode
      ? 'https://api.shift-trading-erp.com/api'
      : kIsWeb
          ? 'http://localhost:8000/api'
          : 'http://10.0.2.2:8000/api';
  
  static const Duration timeoutDuration = Duration(seconds: 30);
  
  final FlutterSecureStorage _storage = const FlutterSecureStorage();

  // Token management
  Future<void> setToken(String token) async {
    await _storage.write(key: 'auth_token', value: token);
  }

  Future<String?> getToken() async {
    return await _storage.read(key: 'auth_token');
  }

  Future<void> clearToken() async {
    await _storage.delete(key: 'auth_token');
  }

  Future<bool> hasToken() async {
    final token = await getToken();
    return token != null && token.isNotEmpty;
  }

  // Headers
  Future<Map<String, String>> _headers({bool isMultipart = false}) async {
    final token = await getToken();
    final headers = <String, String>{
      'Accept': 'application/json',
      if (!isMultipart) 'Content-Type': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
    return headers;
  }

  // Response handler
  dynamic _handleResponse(http.Response response) {
    dynamic body;
    try {
      body = jsonDecode(response.body);
    } catch (e) {
      // If response is not JSON, return a message with the status code
      throw ApiException('Server returned an invalid response (${response.statusCode}).');
    }
    
    if (response.statusCode >= 200 && response.statusCode < 300) {
      return body;
    } else if (response.statusCode == 401) {
      throw ApiException('Session expired. Please login again.');
    } else {
      final message = body['message'] ?? 'Something went wrong (HTTP ${response.statusCode})';
      throw ApiException(message.toString());
    }
  }

  // GET
  Future<dynamic> get(String endpoint, {Map<String, String>? queryParams}) async {
    try {
      final uri = Uri.parse('$baseUrl/$endpoint').replace(queryParameters: queryParams);
      final response = await http.get(uri, headers: await _headers()).timeout(timeoutDuration);
      return _handleResponse(response);
    } catch (e) {
      if (e is ApiException) rethrow;
      throw ApiException('Connection error: ${e.toString()}');
    }
  }

  // POST
  Future<dynamic> post(String endpoint, {Map<String, dynamic>? body}) async {
    try {
      final uri = Uri.parse('$baseUrl/$endpoint');
      final response = await http.post(
        uri,
        headers: await _headers(),
        body: jsonEncode(body),
      ).timeout(timeoutDuration);
      return _handleResponse(response);
    } catch (e) {
      if (e is ApiException) rethrow;
      throw ApiException('Connection error: ${e.toString()}');
    }
  }

  // PUT
  Future<dynamic> put(String endpoint, {Map<String, dynamic>? body}) async {
    try {
      final uri = Uri.parse('$baseUrl/$endpoint');
      final response = await http.put(
        uri,
        headers: await _headers(),
        body: jsonEncode(body),
      ).timeout(timeoutDuration);
      return _handleResponse(response);
    } catch (e) {
      if (e is ApiException) rethrow;
      throw ApiException('Connection error: ${e.toString()}');
    }
  }

  // DELETE
  Future<dynamic> delete(String endpoint) async {
    try {
      final uri = Uri.parse('$baseUrl/$endpoint');
      final response = await http.delete(uri, headers: await _headers()).timeout(timeoutDuration);
      return _handleResponse(response);
    } catch (e) {
      if (e is ApiException) rethrow;
      throw ApiException('Cannot connect to server. Check your internet.');
    }
  }

  // Multipart Upload
  Future<dynamic> upload(String endpoint, String filePath, {Map<String, String>? fields}) async {
    try {
      final uri = Uri.parse('$baseUrl/$endpoint');
      final request = http.MultipartRequest('POST', uri);
      request.headers.addAll(await _headers(isMultipart: true));
      request.files.add(await http.MultipartFile.fromPath('file', filePath));
      if (fields != null) {
        request.fields.addAll(fields);
      }
      final streamedResponse = await request.send();
      final response = await http.Response.fromStream(streamedResponse);
      return _handleResponse(response);
    } catch (e) {
      if (e is ApiException) rethrow;
      throw ApiException('Upload failed. Please try again.');
    }
  }
}

class ApiException implements Exception {
  final String message;
  ApiException(this.message);
  @override
  String toString() => message;
}
