<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Services\CategoryTreeService;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    public function test_can_list_categories_by_type()
    {
        $this->actingAsAdmin();

        $response = $this->getJson('/api/categories?filter[type]=product');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data'); // 5 from seeder (Cereals, Teff, White Teff, Maize, Wheat)
    }

    public function test_can_create_category_and_retrieve_tree()
    {
        $this->actingAsAdmin();

        $data = ['name' => 'Barley', 'type' => 'product', 'slug' => 'barley', 'is_active' => true];

        $response = $this->postJson('/api/categories', $data);
        $response->assertStatus(201);

        // tree should now contain the new category
        $tree = $this->getJson('/api/categories/tree/product');
        $tree->assertJsonFragment(['name' => 'Barley']);
    }

    public function test_can_move_category()
    {
        $this->actingAsAdmin();
        $parent = Category::where('slug', 'cereals')->first();
        $service = new CategoryTreeService;
        $child = $service->addNode(null, ['name' => 'Sorghum', 'type' => 'product', 'slug' => 'sorghum']);

        $response = $this->postJson('/api/categories/move', [
            'node_id' => $child->id,
            'new_parent_id' => $parent->id,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('category_closure', [
            'ancestor_id' => $parent->id,
            'descendant_id' => $child->id,
            'depth' => 1,
        ]);
    }
}
