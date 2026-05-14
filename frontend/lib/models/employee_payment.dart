class EmployeePayment {
  final int? id;
  final int employeeId;
  final String? employeeName;
  final double amount;
  final DateTime paymentDate;
  final int? daysWorked;
  final String? workDescription;
  final int? linkedPurchaseId;
  final int? paymentMethodId;
  final String? notes;

  EmployeePayment({
    this.id,
    required this.employeeId,
    this.employeeName,
    required this.amount,
    required this.paymentDate,
    this.daysWorked,
    this.workDescription,
    this.linkedPurchaseId,
    this.paymentMethodId,
    this.notes,
  });

  factory EmployeePayment.fromJson(Map<String, dynamic> json) {
    return EmployeePayment(
      id: json['id'],
      employeeId: json['employee_id'],
      employeeName: json['employee_name'],
      amount: (num.tryParse(json['amount']?.toString() ?? '') ?? 0.0).toDouble(),
      paymentDate: DateTime.parse(json['payment_date']),
      daysWorked: json['days_worked'],
      workDescription: json['work_description'],
      linkedPurchaseId: json['linked_purchase_id'],
      paymentMethodId: json['payment_method_id'],
      notes: json['notes'],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'employee_id': employeeId,
      'amount': amount,
      'payment_date': paymentDate.toIso8601String().split('T')[0],
      'days_worked': daysWorked,
      'work_description': workDescription,
      'linked_purchase_id': linkedPurchaseId,
      'payment_method_id': paymentMethodId,
      'notes': notes,
    };
  }
}
