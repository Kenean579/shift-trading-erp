<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetDepreciationController;
use App\Http\Controllers\AttributeDefinitionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommissionEarnedController;
use App\Http\Controllers\CommissionRuleController;
use App\Http\Controllers\CreditNoteController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeePaymentController;

use App\Http\Controllers\ExchangeRateController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\GoodsReceiptController;
use App\Http\Controllers\InventoryAdjustmentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PaymentTermController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PriceListController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\RefundController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\SalesOrderStatusController;
use App\Http\Controllers\SalesReturnController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\StockItemController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierCreditNoteController;
use App\Http\Controllers\SupplierInvoiceController;
use App\Http\Controllers\SupplierPaymentController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TaxRuleController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UnitConversionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('search', [SearchController::class, 'search']);
    // Auth
    Route::get('user', [AuthController::class, 'user']);
    Route::post('user/profile', [AuthController::class, 'updateProfile']); // Using POST to allow multipart form data
    Route::post('logout', [AuthController::class, 'logout']);

    // API Resources
    Route::apiResource('users', UserController::class);
    Route::apiResource('roles', RoleController::class);
    Route::apiResource('permissions', PermissionController::class);
    Route::apiResource('currencies', CurrencyController::class);
    Route::apiResource('exchange-rates', ExchangeRateController::class);
    Route::apiResource('payment-terms', PaymentTermController::class);
    Route::apiResource('payment-methods', PaymentMethodController::class);
    Route::apiResource('sales-order-statuses', SalesOrderStatusController::class);
    Route::apiResource('units', UnitController::class);
    Route::apiResource('unit-conversions', UnitConversionController::class);

    // Categories custom
    Route::get('categories/tree/{type?}', [CategoryController::class, 'tree']);
    Route::post('categories/move', [CategoryController::class, 'move']);
    Route::apiResource('categories', CategoryController::class);

    Route::apiResource('attribute-definitions', AttributeDefinitionController::class);

    // Products custom
    Route::post('products/{product}/attributes', [ProductController::class, 'syncAttributes']);
    Route::apiResource('products', ProductController::class);

    Route::apiResource('warehouses', WarehouseController::class);
    Route::apiResource('batches', BatchController::class);
    Route::apiResource('stock-items', StockItemController::class);
    Route::apiResource('stock-movements', StockMovementController::class);
    Route::apiResource('inventory-adjustments', InventoryAdjustmentController::class);
    Route::apiResource('suppliers', SupplierController::class);
    Route::apiResource('purchase-orders', PurchaseOrderController::class);
    Route::apiResource('goods-receipts', GoodsReceiptController::class);

    Route::post('supplier-invoices/{invoice}/record-payment', [SupplierInvoiceController::class, 'recordPayment']);
    Route::apiResource('supplier-invoices', SupplierInvoiceController::class);

    Route::apiResource('supplier-payments', SupplierPaymentController::class);
    Route::apiResource('supplier-credit-notes', SupplierCreditNoteController::class);
    Route::apiResource('customers', CustomerController::class);

    Route::post('price-lists/{price_list}/items', [PriceListController::class, 'syncItems']);
    Route::apiResource('price-lists', PriceListController::class);

    // Sales Orders custom
    Route::post('sales-orders/{order}/convert-to-invoice', [SalesOrderController::class, 'convertToInvoice']);
    Route::put('sales-orders/{order}/status', [SalesOrderController::class, 'updateStatus']);
    Route::apiResource('sales-orders', SalesOrderController::class);

    Route::apiResource('shipments', ShipmentController::class);

    // Invoices custom
    Route::post('invoices/{invoice}/record-payment', [InvoiceController::class, 'recordPayment']);
    Route::apiResource('invoices', InvoiceController::class);

    Route::apiResource('payments', PaymentController::class);
    Route::apiResource('sales-returns', SalesReturnController::class);
    Route::apiResource('credit-notes', CreditNoteController::class);
    Route::apiResource('refunds', RefundController::class);
    Route::apiResource('tax-rules', TaxRuleController::class);
    Route::apiResource('expenses', ExpenseController::class);
    Route::apiResource('employees', EmployeeController::class);
    Route::apiResource('employee-payments', EmployeePaymentController::class);

    Route::apiResource('commission-rules', CommissionRuleController::class);
    Route::apiResource('commissions-earned', CommissionEarnedController::class);
    Route::apiResource('assets', AssetController::class);
    Route::apiResource('asset-depreciations', AssetDepreciationController::class);
    Route::apiResource('folders', FolderController::class);

    // Files custom
    Route::post('files/upload', [FileController::class, 'store']); // multipart
    Route::post('files/{file}/link', [FileController::class, 'linkToTransaction']);
    Route::get('files/search', [FileController::class, 'search']);
    Route::apiResource('files', FileController::class)->except(['store']);

    Route::apiResource('tags', TagController::class);

    // Reports
    Route::get('reports/profit-loss', [ReportController::class, 'profitLoss']);
    Route::get('reports/cash-flow', [ReportController::class, 'cashFlow']);
    Route::get('reports/inventory', [ReportController::class, 'inventory']);
    Route::get('reports/tax-liability', [ReportController::class, 'taxLiability']);
    Route::get('dashboard', [DashboardController::class, 'index']);
});
