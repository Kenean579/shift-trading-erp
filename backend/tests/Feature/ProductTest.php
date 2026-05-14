<?php

namespace Tests\Feature;

use App\Models\AttributeDefinition;
use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use Tests\TestCase;

class ProductTest extends TestCase
{
    public function test_can_create_product_with_attributes()
    {
        $admin = $this->actingAsAdmin();
        $unit = Unit::where('name', 'Kilogram')->first();
        $category = Category::where('slug', 'teff')->first();
        $moistureAttr = AttributeDefinition::where('name', 'Moisture %')->first();

        $payload = [
            'name' => 'Test Grain',
            'sku' => 'TST-001',
            'base_unit_id' => $unit->id,
            'category_ids' => [$category->id],
            'attributes' => [
                ['attribute_definition_id' => $moistureAttr->id, 'value' => '10'],
            ],
        ];

        $response = $this->postJson('/api/products', $payload);
        $response->assertStatus(201)
            ->assertJsonPath('data.sku', 'TST-001');

        // verify attributes stored
        $productId = $response->json('data.id');
        $this->assertDatabaseHas('product_attribute_values', [
            'product_id' => $productId,
            'attribute_definition_id' => $moistureAttr->id,
            'value' => '10',
        ]);
    }

    public function test_product_list_includes_dynamic_attributes()
    {
        $admin = $this->actingAsAdmin();

        $product = Product::factory()->create([
            'sku' => 'FACTORY-1',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        $attr = AttributeDefinition::first();
        $product->attributeValues()->create(['attribute_definition_id' => $attr->id, 'value' => '99.9']);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonFragment([
                'sku' => 'FACTORY-1',
            ]);

        // Check for attributes in the response
        $response->assertJsonFragment(['value' => '99.9']);
    }
}
