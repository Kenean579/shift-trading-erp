import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import 'package:file_picker/file_picker.dart';
import '../../providers/document_provider.dart';
import '../../widgets/loading_shimmer.dart';
import '../../widgets/empty_state.dart';

class DocumentListScreen extends StatefulWidget {
  final int? folderId;
  final String? folderName;

  const DocumentListScreen({super.key, this.folderId, this.folderName});

  @override
  State<DocumentListScreen> createState() => _DocumentListScreenState();
}

class _DocumentListScreenState extends State<DocumentListScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<DocumentProvider>().loadDocuments(folderId: widget.folderId);
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(widget.folderName ?? 'documents'.tr()),
        actions: [
          IconButton(
            icon: const Icon(Icons.create_new_folder_outlined),
            onPressed: () => _showCreateFolderDialog(),
          ),
        ],
      ),
      body: Consumer<DocumentProvider>(
        builder: (context, provider, _) {
          if (provider.isLoading && provider.files.isEmpty && provider.folders.isEmpty) {
            return const LoadingShimmer();
          }

          if (provider.files.isEmpty && provider.folders.isEmpty) {
            return EmptyState(message: 'no_documents'.tr(), icon: Icons.folder_open);
          }

          return RefreshIndicator(
            onRefresh: () => provider.loadDocuments(folderId: widget.folderId),
            child: ListView(
              padding: const EdgeInsets.all(12),
              children: [
                // Folders
                ...provider.folders.map((folder) => ListTile(
                  leading: const Icon(Icons.folder, color: Colors.amber),
                  title: Text(folder['name']),
                  onTap: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (_) => DocumentListScreen(
                          folderId: folder['id'],
                          folderName: folder['name'],
                        ),
                      ),
                    );
                  },
                )),
                // Files
                ...provider.files.map((file) => ListTile(
                  leading: _fileIcon(file['extension']),
                  title: Text(file['original_name']),
                  subtitle: Text(file['size_human'] ?? ''),
                  trailing: IconButton(
                    icon: const Icon(Icons.delete_outline, color: Colors.red),
                    onPressed: () => provider.deleteFile(file['id']),
                  ),
                )),
              ],
            ),
          );
        },
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () => _pickAndUploadFile(),
        child: const Icon(Icons.upload_file),
      ),
    );
  }

  Widget _fileIcon(String? ext) {
    switch (ext?.toLowerCase()) {
      case 'pdf': return const Icon(Icons.picture_as_pdf, color: Colors.red);
      case 'jpg':
      case 'png': return const Icon(Icons.image, color: Colors.blue);
      case 'doc':
      case 'docx': return const Icon(Icons.description, color: Colors.blueAccent);
      default: return const Icon(Icons.insert_drive_file, color: Colors.grey);
    }
  }

  Future<void> _pickAndUploadFile() async {
    final result = await FilePicker.platform.pickFiles();
    if (result != null && result.files.single.path != null) {
      if (!mounted) return;
      try {
        await context.read<DocumentProvider>().uploadFile(
          result.files.single.path!,
          folderId: widget.folderId,
        );
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('upload_success'.tr())));
      } catch (e) {
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('upload_failed'.tr())));
      }
    }
  }

  void _showCreateFolderDialog() {
    final controller = TextEditingController();
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text('create_folder'.tr()),
        content: TextField(
          controller: controller,
          decoration: InputDecoration(hintText: 'folder_name'.tr()),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: Text('cancel'.tr())),
          TextButton(
            onPressed: () async {
              if (controller.text.isNotEmpty) {
                await context.read<DocumentProvider>().createFolder(controller.text, parentId: widget.folderId);
                if (context.mounted) {
                  Navigator.pop(ctx);
                }
              }
            },
            child: Text('create'.tr()),
          ),
        ],
      ),
    );
  }
}
