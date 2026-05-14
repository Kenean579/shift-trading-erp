<?php

namespace Tests\Feature;

use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_admin_can_view_dashboard_kpis()
    {
        $this->actingAsAdmin();

        $response = $this->getJson('/api/dashboard');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'total_sales',
                    'current_month_revenue',
                    'low_stock_count',
                    'pending_invoices',
                ],
            ]);
    }

    public function test_unauthenticated_user_cannot_access_dashboard()
    {
        $response = $this->getJson('/api/dashboard');

        $response->assertStatus(401);
    }
}
