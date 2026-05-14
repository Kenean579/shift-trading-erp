import 'customer.dart';

class SalesOrder {
  final int? id;
  final String? orderNumber;
  final int customerId;
  final Customer? customer;
  final double totalAmount;
  final String status;
  final DateTime orderDate;
  final List<SalesOrderItem> items;

  SalesOrder({
    this.id,
    this.orderNumber,
    required this.customerId,
    this.customer,
    required this.totalAmount,
    required this.status,
    required this.orderDate,
    required this.items,
  });

  factory SalesOrder.fromJson(Map<String, dynamic> json) {
    return SalesOrder(
      id: json['id'],
      orderNumber: json['order_number']?.toString(),
      customerId: json['customer_id'] ?? 0,
      customer: json['customer'] != null ? Customer.fromJson(json['customer']) : null,
      totalAmount: (num.tryParse(json['total_amount']?.toString() ?? json['grand_total']?.toString() ?? '') ?? 0.0).toDouble(),
      status: json['status'] ?? 'pending',
      orderDate: DateTime.tryParse(json['order_date'] ?? json['created_at'] ?? '') ?? DateTime.now(),
      items: (json['items'] as List?)?.map((i) => SalesOrderItem.fromJson(i)).toList() ?? [],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'customer_id': customerId,
      'status': status,
      'order_date': orderDate.toIso8601String(),
      'items': items.map((i) => i.toJson()).toList(),
    };
  }
}

class SalesOrderItem {
  final int? id;
  final String itemType; // 'Product' or 'Batch'
  final int itemId;
  final String? name;
  final double quantity;
  final double unitPrice;
  final double subtotal;

  SalesOrderItem({
    this.id,
    required this.itemType,
    required this.itemId,
    this.name,
    required this.quantity,
    required this.unitPrice,
    required this.subtotal,
  });

  factory SalesOrderItem.fromJson(Map<String, dynamic> json) {
    return SalesOrderItem(
      id: json['id'],
      itemType: json['item_type'] ?? 'Product',
      itemId: json['item_id'],
      name: json['name'] ?? json['product_name'] ?? 'Unknown Item',
      quantity: (num.tryParse(json['quantity']?.toString() ?? '') ?? 0.0).toDouble(),
      unitPrice: (num.tryParse(json['unit_price']?.toString() ?? '') ?? 0.0).toDouble(),
      subtotal: (num.tryParse(json['subtotal']?.toString() ?? '') ?? 0.0).toDouble(),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'item_type': itemType,
      'item_id': itemId,
      'quantity': quantity,
      'unit_price': unitPrice,
    };
  }
}
