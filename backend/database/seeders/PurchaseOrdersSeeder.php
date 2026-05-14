<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class PurchaseOrdersSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::where('code', 'MAIN-HQ')->first();
        $admin = User::first();
        $kg = Unit::where('symbol', 'kg')->first();
        
        $matios = Supplier::where('company_name', 'like', '%ማቲዎስ%')->first();
        $coop = Supplier::where('company_name', 'like', '%ዳጉርሳ%')->first();
        $bale = Supplier::where('company_name', 'like', '%ባሌ%')->first();
        $gojam = Supplier::where('company_name', 'like', '%ጎጃም%')->first();
        $arsi = Supplier::where('company_name', 'like', '%አርሲ%')->first();

        $redBeans = Product::where('sku', 'BEA-001-RD')->first();
        $whiteBeans = Product::where('sku', 'BEA-002-WH')->first();
        $peas = Product::where('sku', 'PEA-001-PG')->first();
        $maize = Product::where('sku', 'MAI-001-SD')->first();
        $redTeff = Product::where('sku', 'TEF-002-RD')->first();
        $wheat = Product::where('sku', 'WHT-001')->first();

        if (!$matios || !$coop || !$bale || !$gojam || !$arsi || !$branch || !$redBeans || !$whiteBeans || !$peas || !$maize || !$redTeff || !$wheat) return;

        // Purchase #1: Red Beans from Gash Matios
        $po1 = PurchaseOrder::create([
            'branch_id' => $branch->id,
            'po_number' => 'PO-2025-001',
            'supplier_id' => $matios->id,
            'order_date' => '2025-01-10',
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'status' => 'received',
            'notes' => 'ቀይ ቦሎቄ ከዳጉርሳ',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        PurchaseOrderItem::create([
            'purchase_order_id' => $po1->id,
            'product_id' => $redBeans->id,
            'quantity' => 5000,
            'unit_id' => $kg->id,
            'unit_price' => 85,
            'line_total' => 425000,
        ]);

        // Purchase #2: White Beans & Peas from Dagursa Coop
        $po2 = PurchaseOrder::create([
            'branch_id' => $branch->id,
            'po_number' => 'PO-2025-002',
            'supplier_id' => $coop->id,
            'order_date' => '2025-01-15',
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'status' => 'received',
            'notes' => 'ነጭ ቦሎቄ እና እርግብ አተር',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        PurchaseOrderItem::create([
            'purchase_order_id' => $po2->id,
            'product_id' => $whiteBeans->id,
            'quantity' => 3000,
            'unit_id' => $kg->id,
            'unit_price' => 90,
            'line_total' => 270000,
        ]);

        PurchaseOrderItem::create([
            'purchase_order_id' => $po2->id,
            'product_id' => $peas->id,
            'quantity' => 2000,
            'unit_id' => $kg->id,
            'unit_price' => 75,
            'line_total' => 150000,
        ]);

        // Purchase #3: Maize from Bale
        $po3 = PurchaseOrder::create([
            'branch_id' => $branch->id,
            'po_number' => 'PO-2025-003',
            'supplier_id' => $bale->id,
            'order_date' => '2025-02-01',
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'status' => 'received',
            'notes' => 'በቆሎ ከባሌ',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        PurchaseOrderItem::create([
            'purchase_order_id' => $po3->id,
            'product_id' => $maize->id,
            'quantity' => 10000,
            'unit_id' => $kg->id,
            'unit_price' => 45,
            'line_total' => 450000,
        ]);

        // Purchase #4: Red Teff from Gojam
        $po4 = PurchaseOrder::create([
            'branch_id' => $branch->id,
            'po_number' => 'PO-2025-004',
            'supplier_id' => $gojam->id,
            'order_date' => '2025-02-10',
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'status' => 'received',
            'notes' => 'ቀይ ጤፍ ከጎጃም',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        PurchaseOrderItem::create([
            'purchase_order_id' => $po4->id,
            'product_id' => $redTeff->id,
            'quantity' => 2000,
            'unit_id' => $kg->id,
            'unit_price' => 120,
            'line_total' => 240000,
        ]);

        // Purchase #5: Wheat from Arsi
        $po5 = PurchaseOrder::create([
            'branch_id' => $branch->id,
            'po_number' => 'PO-2025-005',
            'supplier_id' => $arsi->id,
            'order_date' => '2025-02-20',
            'currency' => 'ETB',
            'exchange_rate_to_base' => 1.0,
            'status' => 'received',
            'notes' => 'ስንዴ ከአርሲ',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        PurchaseOrderItem::create([
            'purchase_order_id' => $po5->id,
            'product_id' => $wheat->id,
            'quantity' => 8000,
            'unit_id' => $kg->id,
            'unit_price' => 65,
            'line_total' => 520000,
        ]);
    }
}
