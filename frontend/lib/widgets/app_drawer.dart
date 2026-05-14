import 'package:flutter/material.dart';
import 'package:easy_localization/easy_localization.dart';
import 'package:provider/provider.dart';
import '../providers/auth_provider.dart';
import '../providers/language_provider.dart';
import '../screens/auth/login_screen.dart';
import '../screens/invoices/invoice_list_screen.dart';
import '../screens/documents/document_list_screen.dart';
import '../screens/reports/profit_report_screen.dart';
import '../screens/inventory/stock_list_screen.dart';
import '../screens/suppliers/supplier_list_screen.dart';
import '../screens/customers/customer_list_screen.dart';
import '../screens/products/product_list_screen.dart';
import '../screens/commissions/commission_list_screen.dart';
import '../screens/users/user_list_screen.dart';
import '../screens/settings/settings_screen.dart';

class AppDrawer extends StatelessWidget {
  const AppDrawer({super.key});

  @override
  Widget build(BuildContext context) {
    final authProvider = context.watch<AuthProvider>();
    final langProvider = context.watch<LanguageProvider>();

    return Drawer(
      child: SafeArea(
        child: Column(
          children: [
            // Profile Header
            Container(
              width: double.infinity,
              padding: const EdgeInsets.all(20),
              color: Theme.of(context).colorScheme.primary,
              child: Column(
                children: [
                  CircleAvatar(
                    radius: 40,
                    backgroundColor: Colors.white,
                    child: Icon(Icons.person, size: 40, color: Theme.of(context).colorScheme.primary),
                  ),
                  const SizedBox(height: 12),
                  Text(
                    authProvider.userName ?? 'User',
                    style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  Text(
                    authProvider.userRole ?? '',
                    style: const TextStyle(color: Colors.white70, fontSize: 14),
                  ),
                ],
              ),
            ),

            // Menu Items
            Expanded(
              child: ListView(
                padding: EdgeInsets.zero,
                children: [
                  if (authProvider.hasRole('Admin') || authProvider.hasRole('Manager') || authProvider.hasRole('Employee')) _drawerItem(context, Icons.inventory_2, 'products'.tr(), () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const ProductListScreen()));
                  }),
                  if (authProvider.hasRole('Admin') || authProvider.hasRole('Manager') || authProvider.hasRole('Employee')) _drawerItem(context, Icons.groups, 'customers'.tr(), () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const CustomerListScreen()));
                  }),
                  if (authProvider.hasRole('Admin') || authProvider.hasRole('Manager') || authProvider.hasRole('Employee')) _drawerItem(context, Icons.business, 'suppliers'.tr(), () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const SupplierListScreen()));
                  }),
                  if (authProvider.hasRole('Admin') || authProvider.hasRole('Manager') || authProvider.hasRole('Employee')) _drawerItem(context, Icons.inventory, 'stock'.tr(), () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const StockListScreen()));
                  }),
                  const Divider(),
                  if (authProvider.hasRole('Admin') || authProvider.hasRole('Manager') || authProvider.hasRole('Employee')) _drawerItem(context, Icons.receipt, 'invoices'.tr(), () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const InvoiceListScreen()));
                  }),
                  if (authProvider.hasRole('Admin') || authProvider.hasRole('Manager') || authProvider.hasRole('Employee')) _drawerItem(context, Icons.description, 'documents'.tr(), () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const DocumentListScreen()));
                  }),
                  if (authProvider.hasRole('Admin') || authProvider.hasRole('Manager') || authProvider.hasRole('Employee')) _drawerItem(context, Icons.bar_chart, 'reports'.tr(), () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const ProfitReportScreen()));
                  }),
                  if (authProvider.hasRole('Admin') || authProvider.hasRole('Manager')) _drawerItem(context, Icons.account_balance_wallet, 'commissions'.tr(), () {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => const CommissionListScreen()));
                  }),
                  const Divider(),
                  if (authProvider.hasRole('Admin')) ...[
                    _drawerItem(context, Icons.people, 'users'.tr(), () {
                      Navigator.push(context, MaterialPageRoute(builder: (_) => const UserListScreen()));
                    }),
                    _drawerItem(context, Icons.settings, 'settings'.tr(), () {
                      Navigator.push(context, MaterialPageRoute(builder: (_) => const SettingsScreen()));
                    }),
                    const Divider(),
                  ],
                ],
              ),
            ),

            // Language & Theme
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 16),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text('language'.tr()),
                  Row(
                    children: [
                      _langChip(context, 'am', 'አማ'),
                      const SizedBox(width: 8),
                      _langChip(context, 'en', 'EN'),
                    ],
                  ),
                ],
              ),
            ),
            ListTile(
              leading: Icon(langProvider.isDarkMode ? Icons.light_mode : Icons.dark_mode),
              title: Text(langProvider.isDarkMode ? 'light_mode'.tr() : 'dark_mode'.tr()),
              onTap: () => langProvider.toggleTheme(),
            ),

            // Logout
            ListTile(
              leading: const Icon(Icons.logout, color: Colors.red),
              title: Text('logout'.tr(), style: const TextStyle(color: Colors.red)),
              onTap: () async {
                final confirm = await showDialog<bool>(
                  context: context,
                  builder: (ctx) => AlertDialog(
                    title: Text('logout_confirm'.tr()),
                    actions: [
                      TextButton(onPressed: () => Navigator.pop(ctx, false), child: Text('cancel'.tr())),
                      TextButton(onPressed: () => Navigator.pop(ctx, true), child: Text('logout'.tr())),
                    ],
                  ),
                );
                if (confirm == true && context.mounted) {
                  await authProvider.logout();
                  if (!context.mounted) return;
                  Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => const LoginScreen()));
                }
              },
            ),

            const SizedBox(height: 16),
          ],
        ),
      ),
    );
  }

  Widget _drawerItem(BuildContext context, IconData icon, String title, VoidCallback onTap) {
    return ListTile(
      leading: Icon(icon),
      title: Text(title),
      onTap: () {
        Navigator.pop(context);
        onTap();
      },
    );
  }

  Widget _langChip(BuildContext context, String code, String label) {
    final isSelected = context.locale.languageCode == code;
    return ChoiceChip(
      label: Text(label),
      selected: isSelected,
      onSelected: (selected) {
        if (selected) {
          context.setLocale(Locale(code));
        }
      },
    );
  }
}
