class Expense {
  final int? id;
  final String description;
  final double amount;
  final String currency;
  final DateTime expenseDate;
  final String? categoryName;
  final String? linkedTransactionType;
  final int? linkedTransactionId;
  final String? receiptPath;

  Expense({
    this.id,
    required this.description,
    required this.amount,
    this.currency = 'ETB',
    required this.expenseDate,
    this.categoryName,
    this.linkedTransactionType,
    this.linkedTransactionId,
    this.receiptPath,
  });

  factory Expense.fromJson(Map<String, dynamic> json) {
    return Expense(
      id: json['id'],
      description: json['description'],
      amount: (num.tryParse(json['amount']?.toString() ?? '') ?? 0.0).toDouble(),
      currency: json['currency'] ?? 'ETB',
      expenseDate: DateTime.parse(json['expense_date']),
      categoryName: json['category_name'],
      linkedTransactionType: json['linked_transaction_type'],
      linkedTransactionId: json['linked_transaction_id'],
      receiptPath: json['receipt_path'],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'description': description,
      'amount': amount,
      'currency': currency,
      'expense_date': expenseDate.toIso8601String().split('T')[0],
      'category_name': categoryName,
      'linked_transaction_type': linkedTransactionType,
      'linked_transaction_id': linkedTransactionId,
    };
  }
}
