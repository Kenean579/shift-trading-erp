<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends ApiController
{
    public function search(Request $request): JsonResponse
    {
        $query = $request->input('q');
        if (strlen($query) < 2) {
            return $this->success([], 'Query too short');
        }

        $results = [
            'products' => Product::where('name', 'like', "%$query%")->orWhere('sku', 'like', "%$query%")->limit(5)->get(['id', 'name', 'sku']),
            'customers' => Customer::where('company_name', 'like', "%$query%")->limit(5)->get(['id', 'company_name']),
            'suppliers' => Supplier::where('company_name', 'like', "%$query%")->limit(5)->get(['id', 'company_name']),
            'sales_orders' => SalesOrder::where('order_number', 'like', "%$query%")->limit(5)->get(['id', 'order_number', 'grand_total', 'currency']),
            'purchase_orders' => PurchaseOrder::where('po_number', 'like', "%$query%")->limit(5)->get(['id', 'po_number', 'grand_total', 'currency']),
            'invoices' => Invoice::where('invoice_number', 'like', "%$query%")->limit(5)->get(['id', 'invoice_number', 'grand_total', 'currency']),
        ];

        return $this->success($results, 'Search results retrieved');
    }
}
