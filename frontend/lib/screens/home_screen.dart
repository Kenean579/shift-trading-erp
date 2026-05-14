import 'package:flutter/material.dart';
import 'package:easy_localization/easy_localization.dart';
import '../widgets/app_drawer.dart';
import '../widgets/side_bar.dart';
import 'dashboard/dashboard_screen.dart';
import 'purchases/purchase_order_list_screen.dart';
import 'sales/sales_order_list_screen.dart';
import 'expenses/expense_list_screen.dart';
import 'employees/employee_list_screen.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  int _currentIndex = 0;

  final List<Widget> _screens = [
    const DashboardScreen(),
    const PurchaseOrderListScreen(),
    const SalesOrderListScreen(),
    const ExpenseListScreen(),
    const EmployeeListScreen(),
  ];

  @override
  Widget build(BuildContext context) {
    return LayoutBuilder(
      builder: (context, constraints) {
        final bool isWide = constraints.maxWidth > 800;

        if (isWide) {
          return Scaffold(
            body: Row(
              children: [
                SideBar(
                  selectedIndex: _currentIndex,
                  onSelected: (index) => setState(() => _currentIndex = index),
                  extended: constraints.maxWidth > 1100,
                ),
                const VerticalDivider(thickness: 1, width: 1),
                Expanded(
                  child: Scaffold(
                    appBar: AppBar(
                      title: Text(_getTitle()),
                      elevation: 0,
                      actions: [
                        IconButton(
                          icon: const Icon(Icons.notifications_outlined),
                          onPressed: () {},
                        ),
                      ],
                    ),
                    body: _screens[_currentIndex],
                  ),
                ),
              ],
            ),
          );
        }

        return Scaffold(
          appBar: AppBar(
            title: Text(_getTitle()),
            actions: [
              IconButton(
                icon: const Icon(Icons.notifications_outlined),
                onPressed: () {},
              ),
            ],
          ),
          drawer: const AppDrawer(),
          body: _screens[_currentIndex],
          bottomNavigationBar: NavigationBar(
            selectedIndex: _currentIndex,
            onDestinationSelected: (index) => setState(() => _currentIndex = index),
            destinations: [
              NavigationDestination(
                icon: const Icon(Icons.dashboard_outlined),
                selectedIcon: const Icon(Icons.dashboard),
                label: 'bottom_dashboard'.tr(),
              ),
              NavigationDestination(
                icon: const Icon(Icons.shopping_bag_outlined),
                selectedIcon: const Icon(Icons.shopping_bag),
                label: 'bottom_purchases'.tr(),
              ),
              NavigationDestination(
                icon: const Icon(Icons.shopping_cart_outlined),
                selectedIcon: const Icon(Icons.shopping_cart),
                label: 'bottom_sales'.tr(),
              ),
              NavigationDestination(
                icon: const Icon(Icons.money_off_outlined),
                selectedIcon: const Icon(Icons.money_off),
                label: 'bottom_expenses'.tr(),
              ),
              NavigationDestination(
                icon: const Icon(Icons.people_outlined),
                selectedIcon: const Icon(Icons.people),
                label: 'bottom_employees'.tr(),
              ),
            ],
          ),
        );
      },
    );
  }

  String _getTitle() {
    switch (_currentIndex) {
      case 0: return 'dashboard'.tr();
      case 1: return 'purchases'.tr();
      case 2: return 'sales'.tr();
      case 3: return 'expenses'.tr();
      case 4: return 'employees'.tr();
      default: return 'app_name'.tr();
    }
  }
}
