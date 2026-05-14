import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../providers/employee_provider.dart';
import '../../widgets/loading_shimmer.dart';
import '../../widgets/empty_state.dart';
import '../../models/employee.dart';
import 'employee_form_screen.dart';
import 'employee_payment_screen.dart';

class EmployeeListScreen extends StatefulWidget {
  const EmployeeListScreen({super.key});

  @override
  State<EmployeeListScreen> createState() => _EmployeeListScreenState();
}

class _EmployeeListScreenState extends State<EmployeeListScreen> with SingleTickerProviderStateMixin {
  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 3, vsync: this);
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<EmployeeProvider>().loadEmployees();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('employees'.tr()),
        bottom: TabBar(
          controller: _tabController,
          indicatorColor: Colors.white,
          tabs: [
            Tab(text: 'permanent'.tr()),
            Tab(text: 'temporary'.tr()),
            Tab(text: 'daily'.tr()),
          ],
        ),
      ),
      body: TabBarView(
        controller: _tabController,
        children: const [
          _EmployeeListView(type: 'permanent'),
          _EmployeeListView(type: 'temporary'),
          _EmployeeListView(type: 'daily'),
        ],
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () {
          Navigator.push(context, MaterialPageRoute(builder: (_) => const EmployeeFormScreen()));
        },
        child: const Icon(Icons.person_add),
      ),
    );
  }
}

class _EmployeeListView extends StatelessWidget {
  final String type;

  const _EmployeeListView({required this.type});

  @override
  Widget build(BuildContext context) {
    return Consumer<EmployeeProvider>(
      builder: (context, provider, _) {
        final filteredEmployees = provider.employees.where((e) => e.employeeType == type).toList();

        if (provider.isLoading && filteredEmployees.isEmpty) {
          return const LoadingShimmer();
        }

        if (provider.error != null && filteredEmployees.isEmpty) {
          return Center(child: Text(provider.error!));
        }

        if (filteredEmployees.isEmpty) {
          return EmptyState(
            message: 'no_employees'.tr(),
            icon: Icons.people_outline,
          );
        }

        return RefreshIndicator(
          onRefresh: () => provider.loadEmployees(type: type),
          child: ListView.builder(
            padding: const EdgeInsets.all(12),
            itemCount: filteredEmployees.length,
            itemBuilder: (context, index) {
              final employee = filteredEmployees[index];
              return _EmployeeCard(employee: employee);
            },
          ),
        );
      },
    );
  }
}

class _EmployeeCard extends StatelessWidget {
  final Employee employee;

  const _EmployeeCard({required this.employee});

  @override
  Widget build(BuildContext context) {
    return Card(
      child: ListTile(
        leading: CircleAvatar(
          backgroundColor: Theme.of(context).colorScheme.primaryContainer,
          child: const Icon(Icons.person),
        ),
        title: Text(employee.name, style: const TextStyle(fontWeight: FontWeight.bold)),
        subtitle: Text(employee.position ?? employee.employeeType.tr()),
        trailing: IconButton(
          icon: const Icon(Icons.payment, color: Colors.green),
          onPressed: () {
            Navigator.push(
              context,
              MaterialPageRoute(builder: (_) => EmployeePaymentScreen(employee: employee)),
            );
          },
        ),
        onTap: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (_) => EmployeeFormScreen(employee: employee)),
          );
        },
      ),
    );
  }
}
