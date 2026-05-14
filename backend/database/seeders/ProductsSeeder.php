<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        $kg = Unit::where('symbol', 'kg')->first();
        $admin = User::first();
        $teffCat = Category::where('slug', 'teff')->first();
        $beansCat = Category::where('slug', 'beans')->first();
        $maizeCat = Category::where('slug', 'maize')->first();
        $wheatCat = Category::where('slug', 'wheat')->first();

        $products = [
            [
                'name' => 'ነጭ ጤፍ (White Teff)',
                'sku' => 'TEF-001-WH',
                'category_id' => $teffCat->id,
            ],
            [
                'name' => 'ቀይ ቦሎቄ (Red Beans)',
                'sku' => 'BEA-001-RD',
                'category_id' => $beansCat->id,
            ],
            [
                'name' => 'በቆሎ (Maize/Corn)',
                'sku' => 'MAI-001-SD',
                'category_id' => $maizeCat->id,
            ],
            [
                'name' => 'ነጭ ቦሎቄ (White Beans)',
                'sku' => 'BEA-002-WH',
                'category_id' => $beansCat->id,
            ],
            [
                'name' => 'እርግብ አተር (Pigeon Peas)',
                'sku' => 'PEA-001-PG',
                'category_id' => Category::where('slug', 'peas')->first()->id,
            ],
            [
                'name' => 'ቀይ ጤፍ (Red Teff)',
                'sku' => 'TEF-002-RD',
                'category_id' => $teffCat->id,
            ],
            [
                'name' => 'ስንዴ (Wheat)',
                'sku' => 'WHT-001',
                'category_id' => $wheatCat->id,
            ],
        ];

        foreach ($products as $p) {
            $product = Product::firstOrCreate(
                ['sku' => $p['sku']],
                [
                    'name' => $p['name'],
                    'base_unit_id' => $kg->id,
                    'created_by' => $admin->id,
                    'updated_by' => $admin->id,
                ]
            );

            $product->categories()->sync([$p['category_id']]);
        }
    }
}
