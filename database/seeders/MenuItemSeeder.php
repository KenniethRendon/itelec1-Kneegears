<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $menu = [
            'Meals' => [
                ['Chicken Adobo with Rice', 'Classic soy-vinegar chicken adobo served with steamed rice', 65.00],
                ['Pork Sinigang with Rice', 'Sour tamarind pork soup with vegetables and rice', 70.00],
                ['Tapsilog', 'Beef tapa, garlic rice and fried egg', 75.00],
                ['Longsilog', 'Sweet longganisa, garlic rice and fried egg', 70.00],
                ['Fried Chicken with Rice', 'Crispy fried chicken leg with rice and gravy', 70.00],
            ],
            'Snacks' => [
                ['Siomai (4 pcs)', 'Steamed pork siomai with chili garlic and soy sauce', 30.00],
                ['Banana Cue', 'Deep-fried saba banana with caramelized brown sugar', 15.00],
                ['Fishball Cup', 'Fishballs with sweet or spicy sauce', 20.00],
                ['Turon', 'Banana and langka wrapped in lumpia wrapper, fried', 15.00],
                ['Pancit Canton', 'Stir-fried instant canton noodles with egg', 25.00],
            ],
            'Drinks' => [
                ['Iced Tea', 'Sweet iced tea, 16 oz', 25.00],
                ['Bottled Water', '500 ml purified drinking water', 20.00],
                ['Buko Juice', 'Fresh young coconut juice with strips', 30.00],
                ['3-in-1 Coffee', 'Hot instant coffee', 20.00],
            ],
            'Desserts' => [
                ['Halo-halo', 'Shaved ice with sweet beans, fruits, leche flan and ice cream', 45.00],
                ['Leche Flan', 'Creamy caramel custard slice', 35.00],
            ],
        ];

        foreach ($menu as $categoryName => $items) {
            $category = Category::where('name', $categoryName)->firstOrFail();

            foreach ($items as [$name, $description, $price]) {
                MenuItem::updateOrCreate(
                    ['category_id' => $category->id, 'name' => $name],
                    ['description' => $description, 'price' => $price, 'is_available' => true]
                );
            }
        }
    }
}
