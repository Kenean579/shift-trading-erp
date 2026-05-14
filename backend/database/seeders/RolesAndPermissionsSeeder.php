<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Models to generate permissions for
        $models = [
            'user', 'role', 'permission', 'currency', 'exchange rate', 'payment term',
            'payment method', 'sales order status', 'unit', 'category', 'attribute definition',
            'product', 'warehouse', 'batch', 'stock item', 'stock movement', 'inventory adjustment',
            'supplier', 'purchase order', 'goods receipt', 'supplier invoice', 'supplier payment',
            'supplier credit note', 'customer', 'price list', 'sales order', 'shipment',
            'invoice', 'payment', 'sales return', 'credit note', 'refund', 'tax rule',
            'expense', 'commission rule', 'commission earned', 'asset', 'asset depreciation',
            'folder', 'file', 'tag',
        ];

        $actions = ['view-any', 'view', 'create', 'update', 'delete', 'restore', 'force-delete'];

        $allPermissions = [];
        foreach ($models as $model) {
            foreach ($actions as $action) {
                $allPermissions[] = "{$action} {$model}";
            }
        }

        // Additional specific permissions
        $additionalPermissions = [
            'convert sales order to invoice',
            'record invoice payment',
            'upload documents',
        ];

        $allPermissions = array_merge($allPermissions, $additionalPermissions);

        // Create permissions
        foreach ($allPermissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        // Create roles and assign created permissions

        // 1. Admin
        $roleAdmin = Role::findOrCreate('Admin', 'web');
        $roleAdmin->givePermissionTo(Permission::all());

        // 2. Accountant
        $roleAccountant = Role::findOrCreate('Accountant', 'web');
        $accountantPermissions = array_filter($allPermissions, function ($p) {
            return str_contains($p, 'invoice') ||
                   str_contains($p, 'payment') ||
                   str_contains($p, 'expense') ||
                   str_contains($p, 'asset') ||
                   str_contains($p, 'tax rule');
        });
        $roleAccountant->givePermissionTo($accountantPermissions);

        // 3. Warehouse Manager
        $roleWarehouse = Role::findOrCreate('Warehouse Manager', 'web');
        $warehousePermissions = array_filter($allPermissions, function ($p) {
            return str_contains($p, 'product') ||
                   str_contains($p, 'warehouse') ||
                   str_contains($p, 'stock') ||
                   str_contains($p, 'batch') ||
                   str_contains($p, 'inventory adjustment') ||
                   str_contains($p, 'goods receipt');
        });
        $roleWarehouse->givePermissionTo($warehousePermissions);

        // 4. Salesperson
        $roleSales = Role::findOrCreate('Salesperson', 'web');
        $salesPermissions = array_filter($allPermissions, function ($p) {
            return str_contains($p, 'customer') ||
                   str_contains($p, 'sales order') ||
                   str_contains($p, 'price list');
        });
        $roleSales->givePermissionTo($salesPermissions);
        $roleSales->givePermissionTo('convert sales order to invoice');

        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'is_active' => true,
                'is_employee' => true,
            ]
        );
        $admin->assignRole($roleAdmin);
    }
}
