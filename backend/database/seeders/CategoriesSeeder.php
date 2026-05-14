<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Services\CategoryTreeService;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $service = new CategoryTreeService;

        // Product Categories (Amharic + English)
        $grains = $service->addNode(null, [
            'name' => 'እህል (Cereals)',
            'slug' => 'cereals',
            'type' => 'product',
        ]);

        $service->addNode($grains->id, ['name' => 'ጤፍ (Teff)', 'slug' => 'teff', 'type' => 'product']);
        $service->addNode($grains->id, ['name' => 'በቆሎ (Maize/Corn)', 'slug' => 'maize', 'type' => 'product']);
        $service->addNode($grains->id, ['name' => 'ስንዴ (Wheat)', 'slug' => 'wheat', 'type' => 'product']);

        $pulses = $service->addNode(null, [
            'name' => 'ጥራጥሬ (Pulses)',
            'slug' => 'pulses',
            'type' => 'product',
        ]);

        $service->addNode($pulses->id, ['name' => 'ቦሎቄ (Beans)', 'slug' => 'beans', 'type' => 'product']);
        $service->addNode($pulses->id, ['name' => 'አተር (Peas)', 'slug' => 'peas', 'type' => 'product']);

        // Expense Categories
        $expenses = $service->addNode(null, [
            'name' => 'ወጪዎች (Expenses)',
            'slug' => 'expenses',
            'type' => 'expense',
        ]);

        $service->addNode($expenses->id, ['name' => 'ትራንስፖርት (Transport)', 'slug' => 'transport', 'type' => 'expense']);
        $service->addNode($expenses->id, ['name' => 'መጫኛ ማውረጃ (Loading/Unloading)', 'slug' => 'labor', 'type' => 'expense']);
        $service->addNode($expenses->id, ['name' => 'ማቆርቆሪያ (Bagging)', 'slug' => 'bagging', 'type' => 'expense']);
        $service->addNode($expenses->id, ['name' => 'መጋዘን ኪራይ (Warehouse Rent)', 'slug' => 'warehouse-rent', 'type' => 'expense']);
        $service->addNode($expenses->id, ['name' => 'የሰራተኛ ወጪ (Labor Cost)', 'slug' => 'labor-cost', 'type' => 'expense']);
        $service->addNode($expenses->id, ['name' => 'ሌላ ወጪ (Other Expenses)', 'slug' => 'other-expenses', 'type' => 'expense']);
    }
}
