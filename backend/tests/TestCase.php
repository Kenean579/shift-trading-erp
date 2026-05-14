<?php

namespace Tests;

use App\Models\User;
use Database\Seeders\AttributeDefinitionsSeeder;
use Database\Seeders\CategoriesSeeder;
use Database\Seeders\CompanySettingsSeeder;
use Database\Seeders\CurrenciesSeeder;
use Database\Seeders\DocumentManagementSeeder;
use Database\Seeders\ExchangeRatesSeeder;
use Database\Seeders\FinancialManagementSeeder;
use Database\Seeders\LogisticsAndInvoicesSeeder;
use Database\Seeders\PaymentMethodsSeeder;
use Database\Seeders\PaymentTermsSeeder;
use Database\Seeders\ProcurementTransactionsSeeder;
use Database\Seeders\ReturnsAndRefundsSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Database\Seeders\SalesOrderStatusesSeeder;
use Database\Seeders\SalesTransactionsSeeder;
use Database\Seeders\TaxRulesSeeder;
use Database\Seeders\UnitConversionsSeeder;
use Database\Seeders\UnitsSeeder;
use Database\Seeders\WarehousesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\Models\Role;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed the minimum reference data required for all tests
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->seed(CurrenciesSeeder::class);
        $this->seed(CompanySettingsSeeder::class);
        $this->seed(ExchangeRatesSeeder::class);
        $this->seed(PaymentMethodsSeeder::class);
        $this->seed(PaymentTermsSeeder::class);
        $this->seed(SalesOrderStatusesSeeder::class);
        $this->seed(UnitsSeeder::class);
        $this->seed(UnitConversionsSeeder::class);
        $this->seed(WarehousesSeeder::class);
        $this->seed(CategoriesSeeder::class);
        $this->seed(AttributeDefinitionsSeeder::class);
        $this->seed(TaxRulesSeeder::class);
        $this->seed(ProcurementTransactionsSeeder::class);
        $this->seed(SalesTransactionsSeeder::class);
        $this->seed(LogisticsAndInvoicesSeeder::class);
        $this->seed(ReturnsAndRefundsSeeder::class);
        $this->seed(FinancialManagementSeeder::class);
        $this->seed(DocumentManagementSeeder::class);
    }

    /**
     * Authenticate as the admin user and return his token.
     */
    protected function actingAsAdmin(): User
    {
        $admin = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);

        $role = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin->assignRole($role);
        $admin->refresh();

        $this->actingAs($admin, 'sanctum');

        return $admin;
    }

    /**
     * Authenticate as a salesperson user.
     */
    protected function actingAsSalesperson(): User
    {
        $sales = User::factory()->create([
            'email' => 'sales@test.com',
            'password' => bcrypt('password'),
            'is_employee' => true,
            'employee_details' => [
                'job_title' => 'Sales',
            ],
        ])->assignRole('Salesperson');

        $this->actingAs($sales, 'sanctum');

        return $sales;
    }
}
