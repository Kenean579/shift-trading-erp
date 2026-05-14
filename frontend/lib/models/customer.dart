class Customer {
  final int id;
  final String name;
  final String? email;
  final String phone;
  final String? address;
  final double totalOrders;
  final double balance;

  Customer({
    required this.id,
    required this.name,
    this.email,
    required this.phone,
    this.address,
    required this.totalOrders,
    required this.balance,
  });

  factory Customer.fromJson(Map<String, dynamic> json) {
    return Customer(
      id: json['id'],
      name: json['company_name'] ?? json['name'] ?? 'Unknown Customer',
      email: json['email'],
      phone: json['phone'] ?? '',
      address: json['address'],
      totalOrders: (num.tryParse(json['total_orders_sum']?.toString() ?? '') ?? 0.0).toDouble(),
      balance: (num.tryParse(json['balance']?.toString() ?? '') ?? 0.0).toDouble(),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'phone': phone,
      'address': address,
    };
  }
}
