<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Latest Drops',
                'slug' => 'latest-drops',
                'description' => 'Newest jersey releases',
                'icon' => 'sparkles',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Best Sellers',
                'slug' => 'best-sellers',
                'description' => 'Most popular jerseys',
                'icon' => 'fire',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Hardwood Classics',
                'slug' => 'hardwood-classics',
                'description' => 'Vintage and throwback jerseys',
                'icon' => 'clock',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'City Edition',
                'slug' => 'city-edition',
                'description' => 'Special city-themed jerseys',
                'icon' => 'building',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Statement Edition',
                'slug' => 'statement-edition',
                'description' => 'Bold statement jerseys',
                'icon' => 'star',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
