import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../providers/expense_provider.dart';
import '../../widgets/loading_shimmer.dart';
import '../../widgets/empty_state.dart';
import 'expense_form_screen.dart';

class ExpenseListScreen extends StatefulWidget {
  const ExpenseListScreen({super.key});

  @override
  State<ExpenseListScreen> createState() => _ExpenseListScreenState();
}

class _ExpenseListScreenState extends State<ExpenseListScreen> {
  @override
  void initState() {
    super.initState();
    context.read<ExpenseProvider>().loadExpenses();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('expenses'.tr()),
      ),
      body: Consumer<ExpenseProvider>(
        builder: (context, provider, _) {
          if (provider.isLoading && provider.expenses.isEmpty) {
            return const LoadingShimmer();
          }

          if (provider.error != null && provider.expenses.isEmpty) {
            return Center(child: Text(provider.error!));
          }

          if (provider.expenses.isEmpty) {
            return EmptyState(
              message: 'no_data'.tr(),
              icon: Icons.money_off_outlined,
            );
          }

          return RefreshIndicator(
            onRefresh: () => provider.loadExpenses(),
            child: ListView.builder(
              padding: const EdgeInsets.all(12),
              itemCount: provider.expenses.length,
              itemBuilder: (context, index) {
                final expense = provider.expenses[index];
                return _ExpenseCard(expense: expense);
              },
            ),
          );
        },
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () {
          Navigator.push(context, MaterialPageRoute(builder: (_) => const ExpenseFormScreen()));
        },
        child: const Icon(Icons.add),
      ),
    );
  }
}

class _ExpenseCard extends StatelessWidget {
  final Map<String, dynamic> expense;

  const _ExpenseCard({required this.expense});

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      child: ListTile(
        leading: CircleAvatar(
          backgroundColor: Colors.red.shade50,
          child: const Icon(Icons.outbound, color: Colors.red),
        ),
        title: Text(expense['category_name'] ?? 'General Expense', style: const TextStyle(fontWeight: FontWeight.bold)),
        subtitle: Text(expense['expense_date'] ?? ''),
        trailing: Text(
          '${expense['amount']} ETB',
          style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16, color: Colors.red),
        ),
      ),
    );
  }
}
