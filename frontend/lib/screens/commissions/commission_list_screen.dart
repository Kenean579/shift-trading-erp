import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:easy_localization/easy_localization.dart';
import '../../providers/commission_provider.dart';
import '../../widgets/loading_shimmer.dart';
import '../../widgets/empty_state.dart';

class CommissionListScreen extends StatefulWidget {
  const CommissionListScreen({super.key});

  @override
  State<CommissionListScreen> createState() => _CommissionListScreenState();
}

class _CommissionListScreenState extends State<CommissionListScreen> with SingleTickerProviderStateMixin {
  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<CommissionProvider>().loadRules();
      context.read<CommissionProvider>().loadCommissions();
    });
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('commissions'.tr()),
        bottom: TabBar(
          controller: _tabController,
          tabs: [
            Tab(text: 'rules'.tr()),
            Tab(text: 'earned'.tr()),
          ],
        ),
      ),
      body: TabBarView(
        controller: _tabController,
        children: [
          _CommissionRulesView(),
          _CommissionsEarnedView(),
        ],
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showAddRuleDialog(context),
        child: const Icon(Icons.add),
      ),
    );
  }

  void _showAddRuleDialog(BuildContext context) {
    final nameController = TextEditingController();
    final valueController = TextEditingController();
    String type = 'percentage';

    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text('add_rule'.tr()),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(controller: nameController, decoration: InputDecoration(labelText: 'name'.tr())),
            const SizedBox(height: 8),
            DropdownButtonFormField<String>(
            initialValue: type,
              items: const [
                DropdownMenuItem(value: 'percentage', child: Text('Percentage')),
                DropdownMenuItem(value: 'fixed', child: Text('Fixed Amount')),
              ],
              onChanged: (val) => type = val!,
              decoration: InputDecoration(labelText: 'type'.tr()),
            ),
            const SizedBox(height: 8),
            TextField(
              controller: valueController,
              decoration: InputDecoration(labelText: 'value'.tr()),
              keyboardType: TextInputType.number,
            ),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: Text('cancel'.tr())),
          TextButton(
            onPressed: () async {
              if (nameController.text.isNotEmpty && valueController.text.isNotEmpty) {
                final success = await context.read<CommissionProvider>().createRule({
                  'name': nameController.text,
                  'type': type,
                  'value': double.tryParse(valueController.text) ?? 0.0,
                });
                if (success && ctx.mounted) {
                  Navigator.pop(ctx);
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

class _CommissionRulesView extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return Consumer<CommissionProvider>(
      builder: (context, provider, _) {
        if (provider.isLoading && provider.rules.isEmpty) return const LoadingShimmer();
        if (provider.rules.isEmpty) return EmptyState(message: 'no_commission_rules'.tr(), icon: Icons.rule);

        return RefreshIndicator(
          onRefresh: () => provider.loadRules(),
          child: ListView.builder(
            padding: const EdgeInsets.all(12),
            itemCount: provider.rules.length,
            itemBuilder: (context, index) {
              final rule = provider.rules[index];
              return Card(
                child: ListTile(
                  title: Text(rule.name),
                  subtitle: Text('${rule.type == 'percentage' ? '${rule.value}%' : rule.value} ${rule.description ?? ''}'),
                  trailing: IconButton(
                    icon: const Icon(Icons.delete, color: Colors.red),
                    onPressed: () => provider.deleteRule(rule.id),
                  ),
                ),
              );
            },
          ),
        );
      },
    );
  }
}

class _CommissionsEarnedView extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return Consumer<CommissionProvider>(
      builder: (context, provider, _) {
        if (provider.isLoading && provider.commissions.isEmpty) return const LoadingShimmer();
        if (provider.commissions.isEmpty) return EmptyState(message: 'no_commissions_earned'.tr(), icon: Icons.account_balance_wallet);

        return RefreshIndicator(
          onRefresh: () => provider.loadCommissions(),
          child: ListView.builder(
            padding: const EdgeInsets.all(12),
            itemCount: provider.commissions.length,
            itemBuilder: (context, index) {
              final comm = provider.commissions[index];
              return Card(
                child: ListTile(
                  title: Text(comm.userName ?? 'System'),
                  subtitle: Text('${'invoice'.tr()}: ${comm.invoiceNumber ?? 'N/A'}'),
                  trailing: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Text('ETB ${comm.amount.toStringAsFixed(2)}', style: const TextStyle(fontWeight: FontWeight.bold)),
                      Text(comm.status.toUpperCase(), style: TextStyle(fontSize: 10, color: comm.status == 'paid' ? Colors.green : Colors.orange)),
                    ],
                  ),
                ),
              );
            },
          ),
        );
      },
    );
  }
}
