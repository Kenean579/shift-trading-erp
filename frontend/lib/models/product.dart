class Product {
  final int? id;
  final String name;
  final String? sku;
  final String? description;
  final double price;
  final String? category;
  final double stockQuantity;
  final String unit;

  Product({
    this.id,
    required this.name,
    this.sku,
    this.description,
    this.price = 0.0,
    this.category,
    this.stockQuantity = 0.0,
    this.unit = 'kg',
  });

  factory Product.fromJson(Map<String, dynamic> json) {
    return Product(
      id: json['id'],
      name: json['name'],
      sku: json['sku'],
      description: json['description'],
      price: (num.tryParse(json['price']?.toString() ?? '') ?? 0.0).toDouble(),
      category: json['category_name'],
      stockQuantity: (num.tryParse(json['stock_quantity']?.toString() ?? '') ?? 0.0).toDouble(),
      unit: json['unit_name'] ?? 'kg',
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'sku': sku,
      'description': description,
      'price': price,
      'category_name': category,
      'stock_quantity': stockQuantity,
      'unit_name': unit,
    };
  }
}
