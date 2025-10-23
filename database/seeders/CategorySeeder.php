<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::create([
            'name' => 'Cooked Food',
            'description' => 'Freshly prepared meals from hotels, restaurants, or individuals.',
            'icon' => 'ph ph-bowl-food',
            'image' => null,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Uncooked / Raw Food',
            'description' => 'Rice, flour, lentils, vegetables, and other raw food items.',
            'icon' => 'ph ph-package',
            'image' => null,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Beverages',
            'description' => 'Water, juice, milk, and other drinks donated.',
            'icon' => 'ph ph-cup',
            'image' => null,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Snacks',
            'description' => 'Biscuits, chips, bakery items, and ready-to-eat snacks.',
            'icon' => 'ph ph-cookie',
            'image' => null,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Groceries',
            'description' => 'Essential grocery items for needy families.',
            'icon' => 'ph ph-shopping-cart',
            'image' => null,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'Other Essentials',
            'description' => 'Non-food essentials like hygiene kits, clothes, etc.',
            'icon' => 'ph ph-hand-heart',
            'image' => null,
            'is_active' => true,
        ]);
    }
}
