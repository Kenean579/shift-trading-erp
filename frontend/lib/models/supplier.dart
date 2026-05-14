class Supplier {
  final int id;
  final String name;
  final String? contactPerson;
  final String email;
  final String phone;
  final String? address;
  final String? tin;

  Supplier({
    required this.id,
    required this.name,
    this.contactPerson,
    required this.email,
    required this.phone,
    this.address,
    this.tin,
  });

  factory Supplier.fromJson(Map<String, dynamic> json) {
    return Supplier(
      id: json['id'],
      name: json['company_name'] ?? json['name'] ?? 'Unknown Supplier',
      contactPerson: json['contact_person'],
      email: json['email'] ?? '',
      phone: json['phone'] ?? '',
      address: json['address'],
      tin: json['tin'],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'name': name,
      'contact_person': contactPerson,
      'email': email,
      'phone': phone,
      'address': address,
      'tin': tin,
    };
  }
}
