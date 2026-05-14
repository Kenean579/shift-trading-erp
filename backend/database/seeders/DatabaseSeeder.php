<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BranchesSeeder::class, // Tier-1 Base
            RolesAndPermissionsSeeder::class,
            CurrenciesSeeder::class,
            ExchangeRatesSeeder::class,
            CompanySettingsSeeder::class,
            PaymentMethodsSeeder::class,
            PaymentTermsSeeder::class,
            SalesOrderStatusesSeeder::class,
            UnitsSeeder::class,
            UnitConversionsSeeder::class,
            TaxRulesSeeder::class,
            CategoriesSeeder::class,
            AttributeDefinitionsSeeder::class,
            UsersSeeder::class,
            EmployeesSeeder::class,
            ProductsSeeder::class,
            SuppliersSeeder::class,
            CustomersSeeder::class,
            WarehousesSeeder::class,
            BatchesSeeder::class,
            StockItemsSeeder::class,
            PriceListsSeeder::class,
            PurchaseOrdersSeeder::class,
            SalesOrdersSeeder::class,
            InvoicesSeeder::class,
            ReturnsAndRefundsSeeder::class,
            PaymentsSeeder::class,
            EmployeePaymentsSeeder::class,
            ExpensesSeeder::class,
            NotificationsSeeder::class,
            FoldersSeeder::class,
        ]);
    }
}
