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

class SideBar extends StatelessWidget {
  final int selectedIndex;
  final Function(int) onSelected;
  final bool extended;

  const SideBar({
    super.key,
    required this.selectedIndex,
    required this.onSelected,
    this.extended = true,
  });

  @override
  Widget build(BuildContext context) {
    final authProvider = context.watch<AuthProvider>();
    final langProvider = context.watch<LanguageProvider>();

    return Container(
      width: extended ? 250 : 80,
      color: Theme.of(context).cardColor,
      child: Column(
        children: [
          _buildHeader(context, authProvider),
          Expanded(
            child: ListView(
              children: [
                _navItem(context, 0, Icons.dashboard_outlined, Icons.dashboard, 'bottom_dashboard'.tr()),
                _navItem(context, 1, Icons.shopping_bag_outlined, Icons.shopping_bag, 'bottom_purchases'.tr()),
                _navItem(context, 2, Icons.shopping_cart_outlined, Icons.shopping_cart, 'bottom_sales'.tr()),
                _navItem(context, 3, Icons.money_off_outlined, Icons.money_off, 'bottom_expenses'.tr()),
                _navItem(context, 4, Icons.people_outlined, Icons.people, 'bottom_employees'.tr()),
                const Divider(),
                _actionItem(context, Icons.inventory_2_outlined, 'products'.tr(), const ProductListScreen()),
                _actionItem(context, Icons.groups_outlined, 'customers'.tr(), const CustomerListScreen()),
                _actionItem(context, Icons.business_outlined, 'suppliers'.tr(), const SupplierListScreen()),
                _actionItem(context, Icons.inventory_outlined, 'stock'.tr(), const StockListScreen()),
                _actionItem(context, Icons.receipt_outlined, 'invoices'.tr(), const InvoiceListScreen()),
                _actionItem(context, Icons.description_outlined, 'documents'.tr(), const DocumentListScreen()),
                _actionItem(context, Icons.bar_chart_outlined, 'reports'.tr(), const ProfitReportScreen()),
                if (authProvider.hasRole('Admin') || authProvider.hasRole('Manager'))
                  _actionItem(context, Icons.account_balance_wallet_outlined, 'commissions'.tr(), const CommissionListScreen()),
              ],
            ),
          ),
          const Divider(),
          _buildThemeToggle(context, langProvider),
          _buildLogout(context, authProvider),
          const SizedBox(height: 16),
        ],
      ),
    );
  }

  Widget _buildHeader(BuildContext context, AuthProvider auth) {
    return Container(
      padding: const EdgeInsets.symmetric(vertical: 32, horizontal: 16),
      child: Row(
        mainAxisAlignment: extended ? MainAxisAlignment.start : MainAxisAlignment.center,
        children: [
          CircleAvatar(
            backgroundColor: Theme.of(context).colorScheme.primary,
            child: const Icon(Icons.agriculture, color: Colors.white),
          ),
          if (extended) ...[
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    'SHIFT Trading',
                    style: TextStyle(fontWeight: FontWeight.bold, color: Theme.of(context).colorScheme.primary),
                  ),
                  Text(
                    auth.userName ?? 'User',
                    style: const TextStyle(fontSize: 12, color: Colors.grey),
                    overflow: TextOverflow.ellipsis,
                  ),
                ],
              ),
            ),
          ],
        ],
      ),
    );
  }

  Widget _navItem(BuildContext context, int index, IconData icon, IconData activeIcon, String label) {
    final isSelected = selectedIndex == index;
    return ListTile(
      leading: Icon(isSelected ? activeIcon : icon, color: isSelected ? Theme.of(context).colorScheme.primary : null),
      title: extended ? Text(label, style: TextStyle(color: isSelected ? Theme.of(context).colorScheme.primary : null, fontWeight: isSelected ? FontWeight.bold : null)) : null,
      onTap: () => onSelected(index),
      selected: isSelected,
    );
  }

  Widget _actionItem(BuildContext context, IconData icon, String label, Widget screen) {
    return ListTile(
      leading: Icon(icon),
      title: extended ? Text(label) : null,
      onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => screen)),
    );
  }

  Widget _buildThemeToggle(BuildContext context, LanguageProvider lang) {
    return ListTile(
      leading: Icon(lang.isDarkMode ? Icons.light_mode : Icons.dark_mode),
      title: extended ? Text(lang.isDarkMode ? 'light_mode'.tr() : 'dark_mode'.tr()) : null,
      onTap: () => lang.toggleTheme(),
    );
  }

  Widget _buildLogout(BuildContext context, AuthProvider auth) {
    return ListTile(
      leading: const Icon(Icons.logout, color: Colors.red),
      title: extended ? Text('logout'.tr(), style: const TextStyle(color: Colors.red)) : null,
      onTap: () async {
        await auth.logout();
        if (context.mounted) {
          Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => const LoginScreen()));
        }
      },
    );
  }
}
