<?php

namespace Database\Seeders;

use App\Models\AttributeDefinition;
use App\Models\Category;
use Illuminate\Database\Seeder;

class AttributeDefinitionsSeeder extends Seeder
{
    public function run(): void
    {
        $cereals = Category::where('slug', 'cereals')->first();

        $attrs = [
            ['name' => 'Moisture %',          'type' => 'number', 'options' => null, 'category_id' => $cereals->id, 'is_required' => true],
            ['name' => 'Purity %',            'type' => 'number', 'options' => null, 'category_id' => $cereals->id, 'is_required' => false],
            ['name' => 'Origin',              'type' => 'text',   'options' => null, 'category_id' => null,          'is_required' => false],
            ['name' => 'Organic Certified',   'type' => 'select', 'options' => ['Yes', 'No'], 'category_id' => null, 'is_required' => false],
            ['name' => 'Grade',               'type' => 'select', 'options' => ['A', 'B', 'C', 'Premium'], 'category_id' => null, 'is_required' => true],
        ];

        foreach ($attrs as $attr) {
            AttributeDefinition::updateOrCreate(['name' => $attr['name']], $attr);
        }
    }
}
