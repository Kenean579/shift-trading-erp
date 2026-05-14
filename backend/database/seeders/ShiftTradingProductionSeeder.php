<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Models\PaymentTerm;
use App\Models\Branch;
use App\Models\Contact;
use App\Services\CategoryTreeService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ShiftTradingProductionSeeder extends Seeder
{
    public function run(): void
    {
        $service = new CategoryTreeService;
        $kgUnit = Unit::where('name', 'Kilogram')->first();
        $net15 = PaymentTerm::where('name', 'Net 15')->first();

        // 1. Branches
        $mainBranch = Branch::firstOrCreate(
            ['code' => 'MAIN-HQ'],
            [
                'name' => 'SHIFT Trading HQ',
                'address' => 'Addis Ababa, Ethiopia',
                'phone' => '+251 11 000 000',
                'email' => 'hq@shift-trading.com',
            ]
        );

        // 2. Categories
        $grains = Category::where('slug', 'cereals')->first();
        $pulses = $service->addNode(null, ['name' => 'Pulses', 'type' => 'product', 'slug' => 'pulses']);
        
        // 3. Users
        $admin = User::firstOrCreate(
            ['email' => 'shiferaw@shift-trading.com'],
            [
                'name' => 'Shiferaw Berhanu Adema',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('Admin');

        $manager = User::firstOrCreate(
            ['email' => 'enyew@shift-trading.com'],
            [
                'name' => 'Enyew Melese Haile',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $manager->assignRole('Manager');

        // 4. Suppliers & Contacts
        $suppliers = [
            ['name' => 'Girum Muluneh', 'email' => 'girum@shift.com', 'phone' => '+251 911 111 111'],
            ['name' => 'Wondemu Berhanu', 'email' => 'wondemu@shift.com', 'phone' => '+251 922 222 222'],
            ['name' => 'John', 'email' => 'john@shift.com', 'phone' => '+251 933 333 333'],
            ['name' => 'Gash Mathewos', 'email' => 'mathewos@shift.com', 'phone' => '+251 944 444 444'],
        ];

        foreach ($suppliers as $s) {
            $supplier = Supplier::firstOrCreate(
                ['email' => $s['email']],
                [
                    'company_name' => $s['name'],
                    'contact_person' => $s['name'],
                    'phone' => $s['phone'],
                    'address' => 'Ethiopia',
                    'country' => 'ET',
                    'currency_preference' => 'ETB',
                    'payment_term_id' => $net15->id,
                ]
            );

            // Add polymorphic contacts
            $supplier->contacts()->firstOrCreate(
                ['type' => 'phone', 'value' => $s['phone']],
                ['label' => 'Direct Mobile', 'is_primary' => true]
            );
            $supplier->contacts()->firstOrCreate(
                ['type' => 'email', 'value' => $s['email']],
                ['label' => 'Business Email', 'is_primary' => true]
            );
        }

        // 5. Warehouses
        $mainWarehouse = \App\Models\Warehouse::firstOrCreate(
            ['name' => 'Main Export Warehouse'],
            [
                'branch_id' => $mainBranch->id,
                'location' => 'Addis Ababa Industrial Zone',
                'is_active' => true,
            ]
        );

        // 6. Products
        $maizeCat = Category::where('slug', 'maize')->first();
        
        $products = [
            [
                'name' => 'Red Kidney Beans (ቀይ ቦሎቄ)',
                'sku' => 'PUL-RKB-001',
                'category_id' => $pulses->id,
                'base_unit_id' => $kgUnit->id,
                'stock' => 5000, // Initial stock for seeder
            ],
            [
                'name' => 'White Kidney Beans (ነጭ ቦሎቄ)',
                'sku' => 'PUL-WKB-002',
                'category_id' => $pulses->id,
                'base_unit_id' => $kgUnit->id,
                'stock' => 3500,
            ],
            [
                'name' => 'Maize (በቆሎ)',
                'sku' => 'CER-MAI-001',
                'category_id' => $maizeCat->id,
                'base_unit_id' => $kgUnit->id,
                'stock' => 12000,
            ],
        ];

        foreach ($products as $p) {
            $product = Product::firstOrCreate(
                ['sku' => $p['sku']],
                [
                    'name' => $p['name'],
                    'sku' => $p['sku'],
                    'base_unit_id' => $p['base_unit_id'],
                    'created_by' => $admin->id,
                    'updated_by' => $admin->id,
                ]
            );

            if (isset($p['category_id'])) {
                $product->categories()->sync([$p['category_id']]);
            }

            // Seed initial stock (Polymorphic StockItem)
            if (isset($p['stock'])) {
                \App\Models\StockItem::updateOrCreate(
                    [
                        'warehouse_id' => $mainWarehouse->id,
                        'item_type' => 'App\\Models\\Product',
                        'item_id' => $product->id,
                    ],
                    ['quantity' => $p['stock']]
                );
            }
        }
    }
}
