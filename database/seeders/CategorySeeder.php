<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Meals', 'description' => 'Rice meals and viands'],
            ['name' => 'Snacks', 'description' => 'Quick bites between classes'],
            ['name' => 'Drinks', 'description' => 'Cold and hot beverages'],
            ['name' => 'Desserts', 'description' => 'Sweet treats'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category['name']], $category);
        }
    }
}
