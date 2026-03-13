<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Starters', 'slug' => 'starters', 'order_index' => 1],
            ['name' => 'Main Course', 'slug' => 'main-course', 'order_index' => 2],
            ['name' => 'Desserts', 'slug' => 'desserts', 'order_index' => 3],
            ['name' => 'Drinks', 'slug' => 'drinks', 'order_index' => 4],
        ];

        foreach ($categories as $cat) {
            $category = \App\Models\MenuCategory::create($cat);

            if ($cat['name'] == 'Starters') {
                \App\Models\MenuItem::create([
                    'menu_category_id' => $category->id,
                    'name' => 'Crispy Calamari',
                    'description' => 'Tender calamari rings, lightly battered and served with spicy aioli.',
                    'price' => 12.99,
                    'is_recommended' => true,
                ]);
                \App\Models\MenuItem::create([
                    'menu_category_id' => $category->id,
                    'name' => 'Stuffed Mushrooms',
                    'description' => 'Herbed cheese stuffed mushrooms with a garlic butter drizzle.',
                    'price' => 10.50,
                ]);
            }

            if ($cat['name'] == 'Main Course') {
                \App\Models\MenuItem::create([
                    'menu_category_id' => $category->id,
                    'name' => 'Ribeye Steak',
                    'description' => 'Grilled to perfection, served with truffle mash and seasonal greens.',
                    'price' => 34.00,
                    'is_recommended' => true,
                ]);
                \App\Models\MenuItem::create([
                    'menu_category_id' => $category->id,
                    'name' => 'Lobster Pasta',
                    'description' => 'Fresh lobster in a creamy tomato and basil sauce.',
                    'price' => 28.50,
                ]);
            }

            if ($cat['name'] == 'Desserts') {
                \App\Models\MenuItem::create([
                    'menu_category_id' => $category->id,
                    'name' => 'Chocolate Lava Cake',
                    'description' => 'Warm cake with a molten center, served with vanilla bean ice cream.',
                    'price' => 9.00,
                ]);
            }
        }
    }
}
