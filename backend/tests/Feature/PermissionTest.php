<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    public function test_salesperson_cannot_delete_product()
    {
        $sales = $this->actingAsSalesperson();
        // Ensure an admin exists for the 'created_by' field
        $admin = User::factory()->create(['email' => 'admin_creator@test.com'])->assignRole('Admin');
        $product = Product::factory()->create(['created_by' => $admin->id, 'updated_by' => $admin->id]);

        $response = $this->deleteJson("/api/products/{$product->id}");
        $response->assertStatus(403);
    }

    public function test_admin_can_delete_product()
    {
        $admin = $this->actingAsAdmin();

        $product = Product::factory()->create(['created_by' => $admin->id, 'updated_by' => $admin->id]);
        $response = $this->deleteJson("/api/products/{$product->id}");
        $response->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_access_any_resource()
    {
        $response = $this->getJson('/api/products');
        $response->assertStatus(401);
    }
}
