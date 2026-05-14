class Employee {
  final int? id;
  final String name;
  final String? phone;
  final String employeeType; // permanent, temporary, daily
  final String? position;
  final double? monthlySalary;
  final double? dailyRate;
  final DateTime? joinDate;
  final bool isActive;
  final String? notes;

  Employee({
    this.id,
    required this.name,
    this.phone,
    required this.employeeType,
    this.position,
    this.monthlySalary,
    this.dailyRate,
    this.joinDate,
    this.isActive = true,
    this.notes,
  });

  factory Employee.fromJson(Map<String, dynamic> json) {
    return Employee(
      id: json['id'],
      name: json['name'],
      phone: json['phone'],
      employeeType: json['employee_type'],
      position: json['position'],
      monthlySalary: json['monthly_salary'] != null ? (num.tryParse(json['monthly_salary']?.toString() ?? '') ?? 0.0).toDouble() : null,
      dailyRate: json['daily_rate'] != null ? (num.tryParse(json['daily_rate']?.toString() ?? '') ?? 0.0).toDouble() : null,
      joinDate: json['join_date'] != null ? DateTime.parse(json['join_date']) : null,
      isActive: json['is_active'] ?? true,
      notes: json['notes'],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'name': name,
      'phone': phone,
      'employee_type': employeeType,
      'position': position,
      'monthly_salary': monthlySalary,
      'daily_rate': dailyRate,
      'join_date': joinDate?.toIso8601String(),
      'is_active': isActive,
      'notes': notes,
    };
  }
}
