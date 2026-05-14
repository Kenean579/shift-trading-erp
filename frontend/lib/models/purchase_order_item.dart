class PurchaseOrderItem {
  final int? id;
  final int productId;
  final String? productName;
  final double quantity;
  final int unitId;
  final double unitPrice;
  final double lineTotal;

  PurchaseOrderItem({
    this.id,
    required this.productId,
    this.productName,
    required this.quantity,
    required this.unitId,
    required this.unitPrice,
    required this.lineTotal,
  });

  factory PurchaseOrderItem.fromJson(Map<String, dynamic> json) {
    return PurchaseOrderItem(
      id: json['id'],
      productId: json['product_id'],
      productName: json['product_name'],
      quantity: (num.tryParse(json['quantity']?.toString() ?? '') ?? 0.0).toDouble(),
      unitId: json['unit_id'],
      unitPrice: (num.tryParse(json['unit_price']?.toString() ?? '') ?? 0.0).toDouble(),
      lineTotal: (num.tryParse(json['line_total']?.toString() ?? '') ?? 0.0).toDouble(),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'product_id': productId,
      'quantity': quantity,
      'unit_id': unitId,
      'unit_price': unitPrice,
      'line_total': lineTotal,
    };
  }
}
