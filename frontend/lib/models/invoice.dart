import 'customer.dart';

class Invoice {
  final int? id;
  final String invoiceNumber;
  final int? orderId;
  final int customerId;
  final String? customerName;
  final Customer? customer;
  final DateTime issueDate;
  final DateTime dueDate;
  final double grandTotal;
  final String status; // unpaid, partially_paid, paid, cancelled
  final String? notes;
  final List<InvoiceItem> items;
  final String? currency;

  Invoice({
    this.id,
    required this.invoiceNumber,
    this.orderId,
    required this.customerId,
    this.customerName,
    this.customer,
    required this.issueDate,
    required this.dueDate,
    required this.grandTotal,
    required this.status,
    this.notes,
    this.items = const [],
    this.currency = 'ETB',
  });

  factory Invoice.fromJson(Map<String, dynamic> json) {
    return Invoice(
      id: json['id'],
      invoiceNumber: json['invoice_number'] ?? '',
      orderId: json['order_id'],
      customerId: json['customer_id'] ?? 0,
      customerName: json['customer_name'] ?? json['customer']?['company_name'],
      customer: json['customer'] != null ? Customer.fromJson(json['customer']) : null,
      issueDate: DateTime.tryParse(json['issue_date'] ?? '') ?? DateTime.now(),
      dueDate: DateTime.tryParse(json['due_date'] ?? '') ?? DateTime.now(),
      grandTotal: (num.tryParse(json['grand_total']?.toString() ?? '') ?? 0.0).toDouble(),
      status: json['status'] ?? 'unpaid',
      notes: json['notes'],
      currency: json['currency'],
      items: (json['items'] as List?)?.map((i) => InvoiceItem.fromJson(i)).toList() ?? [],
    );
  }
}

class InvoiceItem {
  final int? id;
  final String? description;
  final double quantity;
  final double unitPrice;
  final double subtotal;
  final String? unit;
  final Map<String, dynamic>? product;

  InvoiceItem({
    this.id,
    this.description,
    required this.quantity,
    required this.unitPrice,
    required this.subtotal,
    this.unit,
    this.product,
  });

  factory InvoiceItem.fromJson(Map<String, dynamic> json) {
    return InvoiceItem(
      id: json['id'],
      description: json['description'] ?? json['product']?['name'],
      quantity: (num.tryParse(json['quantity']?.toString() ?? '') ?? 0.0).toDouble(),
      unitPrice: (num.tryParse(json['unit_price']?.toString() ?? '') ?? 0.0).toDouble(),
      subtotal: (num.tryParse(json['subtotal']?.toString() ?? '') ?? (num.tryParse(json['quantity']?.toString() ?? '') ?? 0.0) * (num.tryParse(json['unit_price']?.toString() ?? '') ?? 0.0)).toDouble(),
      unit: json['unit'],
      product: json['product'],
    );
  }
}
