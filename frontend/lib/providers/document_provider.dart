import 'package:flutter/material.dart';
import '../services/api_service.dart';

class DocumentProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  
  bool _isLoading = false;
  String? _error;
  List<Map<String, dynamic>> _files = [];
  List<Map<String, dynamic>> _folders = [];

  bool get isLoading => _isLoading;
  String? get error => _error;
  List<Map<String, dynamic>> get files => _files;
  List<Map<String, dynamic>> get folders => _folders;

  Future<void> loadDocuments({int? folderId}) async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      // Load Folders
      final foldersRes = await _api.get('folders', queryParams: folderId != null ? {'parent_id': folderId.toString()} : null);
      _folders = List<Map<String, dynamic>>.from(foldersRes['data']);

      // Load Files
      final filesRes = await _api.get('files', queryParams: folderId != null ? {'folder_id': folderId.toString()} : null);
      _files = List<Map<String, dynamic>>.from(filesRes['data']);
    } catch (e) {
      _error = e.toString();
    }

    _isLoading = false;
    notifyListeners();
  }

  Future<void> createFolder(String name, {int? parentId}) async {
    try {
      await _api.post('folders', body: {
        'name': name,
        if (parentId != null) 'parent_id': parentId,
      });
      await loadDocuments(folderId: parentId);
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      rethrow;
    }
  }

  Future<void> uploadFile(String filePath, {int? folderId, String? transactionType, int? transactionId}) async {
    try {
      final fields = <String, String>{
        if (folderId != null) 'folder_id': folderId.toString(),
        if (transactionType != null) 'transaction_type': transactionType,
        if (transactionId != null) 'transaction_id': transactionId.toString(),
      };
      await _api.upload('files/upload', filePath, fields: fields);
      await loadDocuments(folderId: folderId);
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      rethrow;
    }
  }

  Future<void> deleteFile(int id) async {
    try {
      await _api.delete('files/$id');
      _files.removeWhere((f) => f['id'] == id);
      notifyListeners();
    } catch (e) {
      _error = e.toString();
      notifyListeners();
    }
  }
}
