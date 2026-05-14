<?php

namespace Tests\Feature;

use App\Models\Supplier;
use Tests\TestCase;

class SupplierTest extends TestCase
{
    public function test_can_list_suppliers()
    {
        $this->actingAsAdmin();
        Supplier::factory()->count(3)->create();

        $response = $this->getJson('/api/suppliers');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_supplier()
    {
        $this->actingAsAdmin();

        $payload = [
            'company_name' => 'Global Grains Ltd',
            'contact_person' => 'John Doe',
            'email' => 'contact@globalgrains.com',
            'phone' => '+123456789',
            'address' => '123 Harbor Way',
            'country' => 'US',
        ];

        $response = $this->postJson('/api/suppliers', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.company_name', 'Global Grains Ltd');

        $this->assertDatabaseHas('suppliers', ['email' => 'contact@globalgrains.com']);
    }
}
