<?php

namespace Tests\Feature;

use App\Models\Customer;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    public function test_can_list_customers()
    {
        $this->actingAsAdmin();
        Customer::factory()->count(2)->create();

        $response = $this->getJson('/api/customers');

        $response->assertStatus(200);
    }

    public function test_can_create_customer()
    {
        $this->actingAsAdmin();

        $payload = [
            'company_name' => 'African Trade Hub',
            'email' => 'sales@athub.com',
            'phone' => '+251911223344',
            'country' => 'US',
            'address' => 'Bole Road, Addis Ababa',
        ];

        $response = $this->postJson('/api/customers', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseHas('customers', ['company_name' => 'African Trade Hub']);
    }

    public function test_can_search_customers_by_country()
    {
        $this->actingAsAdmin();
        Customer::factory()->create(['country' => 'KE', 'company_name' => 'Kenya Exporters']);
        Customer::factory()->create(['country' => 'ET', 'company_name' => 'Ethiopia Grain']);

        $response = $this->getJson('/api/customers?filter[country]=KE');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.company_name', 'Kenya Exporters');
    }
}
