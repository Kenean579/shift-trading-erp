class StockItem {
  final int id;
  final String itemType; // 'Product' or 'Batch'
  final int itemId;
  final String? name; // Unified name from backend
  final int warehouseId;
  final String? warehouseName;
  final double quantity;
  final String unit;
  final DateTime? updatedAt;

  StockItem({
    required this.id,
    required this.itemType,
    required this.itemId,
    this.name,
    required this.warehouseId,
    this.warehouseName,
    required this.quantity,
    required this.unit,
    this.updatedAt,
  });

  factory StockItem.fromJson(Map<String, dynamic> json) {
    return StockItem(
      id: json['id'],
      itemType: json['item_type'] ?? 'Product',
      itemId: json['item_id'],
      name: json['name'] ?? json['product_name'] ?? 'Unknown Item',
      warehouseId: json['warehouse_id'],
      warehouseName: json['warehouse_name'],
      quantity: (num.tryParse(json['quantity']?.toString() ?? '') ?? 0.0).toDouble(),
      unit: json['unit'] ?? 'kg',
      updatedAt: json['updated_at'] != null ? DateTime.parse(json['updated_at']) : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'warehouse_id': warehouseId,
      'item_type': itemType,
      'item_id': itemId,
      'quantity': quantity,
    };
  }
}
