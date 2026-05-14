<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\SalesOrderStatus;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class SalesOrdersSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::where('code', 'MAIN-HQ')->first();
        $admin = User::first();
        $kg = Unit::where('symbol', 'kg')->first();
        
        $john = Customer::where('company_name', 'like', '%John%')->first();
        $nairobi = Customer::where('company_name', 'like', '%Nairobi%')->first();
        $addis = Customer::where('company_name', 'like', '%Addis%')->first();
        $djibouti = Customer::where('company_name', 'like', '%Djibouti%')->first();
        $akafa = Customer::where('company_name', 'like', '%Akafa%')->first();

        $redBeans = Product::where('sku', 'BEA-001-RD')->first();
        $whiteBeans = Product::where('sku', 'BEA-002-WH')->first();
        $maize = Product::where('sku', 'MAI-001-SD')->first();
        $wheat = Product::where('sku', 'WHT-001')->first();
        $peas = Product::where('sku', 'PEA-001-PG')->first();
        $redTeff = Product::where('sku', 'TEF-002-RD')->first();

        $invoicedStatus = SalesOrderStatus::where('name', 'Invoiced')->first();
        $confirmedStatus = SalesOrderStatus::where('name', 'Confirmed')->first();

        if (!$john || !$nairobi || !$addis || !$djibouti || !$akafa || !$invoicedStatus || !$branch) return;

        // SALE #1: To John Export - Red Beans
        $so1 = SalesOrder::create([
            'branch_id' => $branch->id,
            'order_number' => 'SO-2025-001',
            'customer_id' => $john->id,
            'order_date' => '2025-01-20',
            'currency' => 'USD',
            'exchange_rate_to_base' => 56.50,
            'status_id' => $invoicedStatus->id,
            'notes' => 'ቀይ ቦሎቄ ለጆን - ኤክስፖርት',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);
        SalesOrderItem::create([
            'order_id' => $so1->id,
            'item_type' => 'App\\Models\\Product',
            'item_id' => $redBeans->id,
            'quantity' => 4000,
            'unit_id' => $kg->id,
            'unit_price' => 2.50,
            'line_total' => 10000,
        ]);

        // SALE #2: To John Export - White Beans
        $so2 = SalesOrder::create([
            'branch_id' => $branch->id,
            'order_number' => 'SO-2025-002',
            'customer_id' => $john->id,
            'order_date' => '2025-01-25',
            'currency' => 'USD',
            'exchange_rate_to_base' => 56.50,
            'status_id' => $invoicedStatus->id,
            'notes' => 'ነጭ ቦሎቄ ለጆን',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);
        SalesOrderItem::create([
            'order_id' => $so2->id,
            'item_type' => 'App\\Models\\Product',
            'item_id' => $whiteBeans->id,
            'quantity' => 2500,
            'unit_id' => $kg->id,
            'unit_price' => 2.80,
            'line_total' => 7000,
        ]);

        // SALE #3: To Nairobi Grain Importers - Red Beans
        $so3 = SalesOrder::create([
            'branch_id' => $branch->id,
            'order_number' => 'SO-2025-003',
            'customer_id' => $nairobi->id,
            'order_date' => '2025-02-05',
            'currency' => 'USD',
            'exchange_rate_to_base' => 56.50,
            'status_id' => $invoicedStatus->id,
            'notes' => 'ቀይ ቦሎቄ ወደ ኬንያ',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);
        SalesOrderItem::create([
            'order_id' => $so3->id,
            'item_type' => 'App\\Models\\Product',
            'item_id' => $redBeans->id,
            'quantity' => 1000,
            'unit_id' => $kg->id,
            'unit_price' => 2.60,
            'line_total' => 2600,
        ]);

        // SALE #4: To Addis Grain Wholesale - Maize
        $so4 = SalesOrder::create([
            'branch_id' => $branch->id,
            'order_number' => 'SO-2025-004',
            'customer_id' => $addis->id,
            'order_date' => '2025-02-10',
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'status_id' => $invoicedStatus->id,
            'notes' => 'በቆሎ ለአዲስ አበባ ነጋዴ',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);
        SalesOrderItem::create([
            'order_id' => $so4->id,
            'item_type' => 'App\\Models\\Product',
            'item_id' => $maize->id,
            'quantity' => 5000,
            'unit_id' => $kg->id,
            'unit_price' => 58,
            'line_total' => 290000,
        ]);

        // SALE #5: To Addis Grain Wholesale - Wheat
        $so5 = SalesOrder::create([
            'branch_id' => $branch->id,
            'order_number' => 'SO-2025-005',
            'customer_id' => $addis->id,
            'order_date' => '2025-02-15',
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'status_id' => $invoicedStatus->id,
            'notes' => 'ስንዴ ለሜርካቶ',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);
        SalesOrderItem::create([
            'order_id' => $so5->id,
            'item_type' => 'App\\Models\\Product',
            'item_id' => $wheat->id,
            'quantity' => 3000,
            'unit_id' => $kg->id,
            'unit_price' => 78,
            'line_total' => 234000,
        ]);

        // SALE #6: To Djibouti Trading Co - Pigeon Peas
        $so6 = SalesOrder::create([
            'branch_id' => $branch->id,
            'order_number' => 'SO-2025-006',
            'customer_id' => $djibouti->id,
            'order_date' => '2025-02-20',
            'currency' => 'USD',
            'exchange_rate_to_base' => 56.50,
            'status_id' => $confirmedStatus->id,
            'notes' => 'እርግብ አተር ወደ ጅቡቲ',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);
        SalesOrderItem::create([
            'order_id' => $so6->id,
            'item_type' => 'App\\Models\\Product',
            'item_id' => $peas->id,
            'quantity' => 1500,
            'unit_id' => $kg->id,
            'unit_price' => 2.20,
            'line_total' => 3300,
        ]);

        // SALE #7: To Akafa Local Trading - Red Teff
        $so7 = SalesOrder::create([
            'branch_id' => $branch->id,
            'order_number' => 'SO-2025-007',
            'customer_id' => $akafa->id,
            'order_date' => '2025-03-01',
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'status_id' => $invoicedStatus->id,
            'notes' => 'ቀይ ጤፍ ለአካፋ',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);
        SalesOrderItem::create([
            'order_id' => $so7->id,
            'item_type' => 'App\\Models\\Product',
            'item_id' => $redTeff->id,
            'quantity' => 500,
            'unit_id' => $kg->id,
            'unit_price' => 140,
            'line_total' => 70000,
        ]);
    }
}
