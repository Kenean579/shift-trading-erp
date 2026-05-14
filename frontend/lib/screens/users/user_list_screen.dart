import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../providers/user_provider.dart';
import '../../widgets/loading_shimmer.dart';
import '../../widgets/empty_state.dart';

class UserListScreen extends StatefulWidget {
  const UserListScreen({super.key});

  @override
  State<UserListScreen> createState() => _UserListScreenState();
}

class _UserListScreenState extends State<UserListScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<UserProvider>().loadUsers();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('users'.tr()),
      ),
      body: Consumer<UserProvider>(
        builder: (context, provider, _) {
          if (provider.isLoading && provider.users.isEmpty) return const LoadingShimmer();
          if (provider.users.isEmpty) return EmptyState(message: 'no_data'.tr(), icon: Icons.people_outline);

          return RefreshIndicator(
            onRefresh: () => provider.loadUsers(),
            child: ListView.builder(
              padding: const EdgeInsets.all(12),
              itemCount: provider.users.length,
              itemBuilder: (context, index) {
                final user = provider.users[index];
                return Card(
                  child: ListTile(
                    leading: CircleAvatar(
                      child: Text(user['name']?[0]?.toUpperCase() ?? '?'),
                    ),
                    title: Text(user['name'] ?? ''),
                    subtitle: Text(user['email'] ?? ''),
                    trailing: Chip(
                      label: Text(user['role'] ?? 'User', style: const TextStyle(fontSize: 10)),
                      backgroundColor: Theme.of(context).colorScheme.secondaryContainer,
                    ),
                  ),
                );
              },
            ),
          );
        },
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showAddUserDialog(),
        child: const Icon(Icons.person_add),
      ),
    );
  }

  void _showAddUserDialog() {
    final nameController = TextEditingController();
    final emailController = TextEditingController();
    final passwordController = TextEditingController();
    String selectedRole = 'Employee';

    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text('add_user'.tr()),
        content: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: nameController, decoration: InputDecoration(labelText: 'name'.tr())),
              TextField(controller: emailController, decoration: InputDecoration(labelText: 'email'.tr())),
              TextField(controller: passwordController, decoration: InputDecoration(labelText: 'password'.tr()), obscureText: true),
              DropdownButtonFormField<String>(
                initialValue: selectedRole,
                items: ['Admin', 'Manager', 'Employee']
                    .map((r) => DropdownMenuItem(value: r, child: Text(r)))
                    .toList(),
                onChanged: (val) => selectedRole = val!,
                decoration: InputDecoration(labelText: 'role'.tr()),
              ),
            ],
          ),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: Text('cancel'.tr())),
          TextButton(
            onPressed: () async {
              if (nameController.text.isNotEmpty && emailController.text.isNotEmpty) {
                try {
                  await context.read<UserProvider>().createUser({
                    'name': nameController.text,
                    'email': emailController.text,
                    'password': passwordController.text,
                    'role': selectedRole,
                  });
                  if (ctx.mounted) {
                    Navigator.pop(ctx);
                  }
                } catch (e) {
                  if (mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(
                      SnackBar(content: Text(e.toString())),
                    );
                  }
                }
              }
            },
            child: Text('save'.tr()),
          ),
        ],
      ),
    );
  }
}
