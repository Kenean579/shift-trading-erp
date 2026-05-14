class CommissionRule {
  final int id;
  final String name;
  final String type; // percentage, fixed
  final double value;
  final String? description;
  final bool isActive;

  CommissionRule({
    required this.id,
    required this.name,
    required this.type,
    required this.value,
    this.description,
    required this.isActive,
  });

  factory CommissionRule.fromJson(Map<String, dynamic> json) {
    return CommissionRule(
      id: json['id'],
      name: json['name'] ?? '',
      type: json['type'] ?? 'percentage',
      value: (num.tryParse(json['value']?.toString() ?? '') ?? 0.0).toDouble(),
      description: json['description'],
      isActive: json['is_active'] ?? true,
    );
  }

  Map<String, dynamic> toJson() => {
    'name': name,
    'type': type,
    'value': value,
    'description': description,
    'is_active': isActive,
  };
}

class CommissionEarned {
  final int id;
  final int? userId;
  final String? userName;
  final int? invoiceId;
  final String? invoiceNumber;
  final double amount;
  final DateTime earnedAt;
  final String status; // pending, paid

  CommissionEarned({
    required this.id,
    this.userId,
    this.userName,
    this.invoiceId,
    this.invoiceNumber,
    required this.amount,
    required this.earnedAt,
    required this.status,
  });

  factory CommissionEarned.fromJson(Map<String, dynamic> json) {
    return CommissionEarned(
      id: json['id'],
      userId: json['user_id'],
      userName: json['user']?['name'],
      invoiceId: json['invoice_id'],
      invoiceNumber: json['invoice']?['invoice_number'],
      amount: (num.tryParse(json['amount']?.toString() ?? '') ?? 0.0).toDouble(),
      earnedAt: DateTime.parse(json['created_at']),
      status: json['status'] ?? 'pending',
    );
  }
}
