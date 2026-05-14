import 'package:flutter/material.dart';
import 'package:easy_localization/easy_localization.dart';
import 'package:provider/provider.dart';
import '../../providers/language_provider.dart';
import '../../providers/auth_provider.dart';

class SettingsScreen extends StatelessWidget {
  const SettingsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final langProvider = context.watch<LanguageProvider>();
    final authProvider = context.watch<AuthProvider>();

    return Scaffold(
      appBar: AppBar(
        title: Text('settings'.tr()),
      ),
      body: ListView(
        children: [
          _buildSectionHeader(context, 'appearance'.tr()),
          ListTile(
            leading: Icon(langProvider.isDarkMode ? Icons.dark_mode : Icons.light_mode),
            title: Text('dark_mode'.tr()),
            trailing: Switch(
              value: langProvider.isDarkMode,
              onChanged: (_) => langProvider.toggleTheme(),
            ),
          ),
          ListTile(
            leading: const Icon(Icons.language),
            title: Text('language'.tr()),
            trailing: DropdownButton<String>(
              value: context.locale.languageCode,
              items: const [
                DropdownMenuItem(value: 'en', child: Text('English')),
                DropdownMenuItem(value: 'am', child: Text('አማርኛ')),
              ],
              onChanged: (val) {
                if (val != null) {
                  context.setLocale(Locale(val));
                }
              },
            ),
          ),
          
          const Divider(),
          _buildSectionHeader(context, 'account'.tr()),
          ListTile(
            leading: const Icon(Icons.person_outline),
            title: Text('profile'.tr()),
            subtitle: Text(authProvider.userName ?? ''),
            onTap: () {
              // Navigate to profile
            },
          ),
          ListTile(
            leading: const Icon(Icons.lock_outline),
            title: Text('change_password'.tr()),
            onTap: () {
              // Navigate to change password
            },
          ),

          const Divider(),
          _buildSectionHeader(context, 'system'.tr()),
          ListTile(
            leading: const Icon(Icons.info_outline),
            title: Text('about'.tr()),
            subtitle: const Text('Version 1.0.0'),
          ),
          ListTile(
            leading: const Icon(Icons.help_outline),
            title: Text('help_support'.tr()),
            onTap: () {},
          ),
        ],
      ),
    );
  }

  Widget _buildSectionHeader(BuildContext context, String title) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 16, 16, 8),
      child: Text(
        title.toUpperCase(),
        style: TextStyle(
          fontSize: 12,
          fontWeight: FontWeight.bold,
          color: Theme.of(context).colorScheme.primary,
        ),
      ),
    );
  }
}
