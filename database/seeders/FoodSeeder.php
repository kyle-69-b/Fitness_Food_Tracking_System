<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Food;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $foods = [
            ['name' => 'Apple', 'calories' => 95, 'protein' => 0, 'carbs' => 25, 'fat' => 0],
            ['name' => 'Banana', 'calories' => 105, 'protein' => 1, 'carbs' => 27, 'fat' => 0],
            ['name' => 'Orange', 'calories' => 62, 'protein' => 1, 'carbs' => 15, 'fat' => 0],
            ['name' => 'Strawberries (100g)', 'calories' => 32, 'protein' => 1, 'carbs' => 8, 'fat' => 0],
            ['name' => 'Blueberries (100g)', 'calories' => 57, 'protein' => 0, 'carbs' => 14, 'fat' => 0],
            ['name' => 'Raspberries (100g)', 'calories' => 52, 'protein' => 1, 'carbs' => 12, 'fat' => 0],
            ['name' => 'Pineapple (100g)', 'calories' => 50, 'protein' => 0, 'carbs' => 13, 'fat' => 0],
            ['name' => 'Grapes (100g)', 'calories' => 69, 'protein' => 1, 'carbs' => 18, 'fat' => 0],
            ['name' => 'Watermelon (100g)', 'calories' => 30, 'protein' => 1, 'carbs' => 8, 'fat' => 0],
            ['name' => 'Kiwi', 'calories' => 42, 'protein' => 1, 'carbs' => 10, 'fat' => 0],

            ['name' => 'Egg (large)', 'calories' => 70, 'protein' => 6, 'carbs' => 0, 'fat' => 5],
            ['name' => 'Chicken Breast (100g)', 'calories' => 165, 'protein' => 31, 'carbs' => 0, 'fat' => 4],
            ['name' => 'Turkey Breast (100g)', 'calories' => 135, 'protein' => 29, 'carbs' => 0, 'fat' => 1],
            ['name' => 'Salmon (100g)', 'calories' => 208, 'protein' => 20, 'carbs' => 0, 'fat' => 13],
            ['name' => 'Tuna (100g)', 'calories' => 132, 'protein' => 28, 'carbs' => 0, 'fat' => 1],
            ['name' => 'Beef (100g, lean)', 'calories' => 250, 'protein' => 26, 'carbs' => 0, 'fat' => 15],
            ['name' => 'Pork (100g, lean)', 'calories' => 242, 'protein' => 27, 'carbs' => 0, 'fat' => 14],
            ['name' => 'Shrimp (100g)', 'calories' => 99, 'protein' => 24, 'carbs' => 0, 'fat' => 1],
            ['name' => 'Tofu (100g)', 'calories' => 76, 'protein' => 8, 'carbs' => 2, 'fat' => 4],
            ['name' => 'Tempeh (100g)', 'calories' => 193, 'protein' => 19, 'carbs' => 9, 'fat' => 11],

            ['name' => 'Oatmeal (1 cup)', 'calories' => 158, 'protein' => 6, 'carbs' => 27, 'fat' => 3],
            ['name' => 'Rice (1 cup cooked)', 'calories' => 205, 'protein' => 4, 'carbs' => 45, 'fat' => 0],
            ['name' => 'Quinoa (1 cup cooked)', 'calories' => 222, 'protein' => 8, 'carbs' => 39, 'fat' => 3],
            ['name' => 'Brown Rice (1 cup)', 'calories' => 216, 'protein' => 5, 'carbs' => 45, 'fat' => 2],
            ['name' => 'Pasta (1 cup cooked)', 'calories' => 221, 'protein' => 8, 'carbs' => 43, 'fat' => 1],
            ['name' => 'Bread (1 slice, whole wheat)', 'calories' => 69, 'protein' => 3, 'carbs' => 12, 'fat' => 1],
            ['name' => 'Bagel (plain)', 'calories' => 245, 'protein' => 9, 'carbs' => 48, 'fat' => 1],
            ['name' => 'Tortilla (1 medium)', 'calories' => 94, 'protein' => 3, 'carbs' => 19, 'fat' => 2],
            ['name' => 'English Muffin', 'calories' => 134, 'protein' => 5, 'carbs' => 25, 'fat' => 1],
            ['name' => 'Pancakes (1 medium)', 'calories' => 86, 'protein' => 2, 'carbs' => 14, 'fat' => 2],

            ['name' => 'Almonds (28g)', 'calories' => 160, 'protein' => 6, 'carbs' => 6, 'fat' => 14],
            ['name' => 'Peanuts (28g)', 'calories' => 161, 'protein' => 7, 'carbs' => 6, 'fat' => 14],
            ['name' => 'Walnuts (28g)', 'calories' => 185, 'protein' => 4, 'carbs' => 4, 'fat' => 18],
            ['name' => 'Cashews (28g)', 'calories' => 155, 'protein' => 5, 'carbs' => 9, 'fat' => 12],
            ['name' => 'Chia Seeds (28g)', 'calories' => 138, 'protein' => 5, 'carbs' => 12, 'fat' => 9],
            ['name' => 'Flax Seeds (28g)', 'calories' => 150, 'protein' => 5, 'carbs' => 8, 'fat' => 12],
            ['name' => 'Sunflower Seeds (28g)', 'calories' => 164, 'protein' => 6, 'carbs' => 6, 'fat' => 14],
            ['name' => 'Pumpkin Seeds (28g)', 'calories' => 151, 'protein' => 7, 'carbs' => 5, 'fat' => 13],
            ['name' => 'Peanut Butter (2 tbsp)', 'calories' => 188, 'protein' => 8, 'carbs' => 6, 'fat' => 16],
            ['name' => 'Almond Butter (2 tbsp)', 'calories' => 196, 'protein' => 7, 'carbs' => 6, 'fat' => 18],

            ['name' => 'Broccoli (100g)', 'calories' => 55, 'protein' => 4, 'carbs' => 11, 'fat' => 0],
            ['name' => 'Spinach (100g)', 'calories' => 23, 'protein' => 3, 'carbs' => 4, 'fat' => 0],
            ['name' => 'Kale (100g)', 'calories' => 49, 'protein' => 4, 'carbs' => 9, 'fat' => 1],
            ['name' => 'Carrots (100g)', 'calories' => 41, 'protein' => 1, 'carbs' => 10, 'fat' => 0],
            ['name' => 'Cucumber (100g)', 'calories' => 16, 'protein' => 1, 'carbs' => 4, 'fat' => 0],
            ['name' => 'Bell Pepper (100g)', 'calories' => 31, 'protein' => 1, 'carbs' => 6, 'fat' => 0],
            ['name' => 'Tomato (100g)', 'calories' => 18, 'protein' => 1, 'carbs' => 4, 'fat' => 0],
            ['name' => 'Zucchini (100g)', 'calories' => 17, 'protein' => 1, 'carbs' => 3, 'fat' => 0],
            ['name' => 'Cauliflower (100g)', 'calories' => 25, 'protein' => 2, 'carbs' => 5, 'fat' => 0],
            ['name' => 'Brussels Sprouts (100g)', 'calories' => 43, 'protein' => 3, 'carbs' => 9, 'fat' => 0],
        ];

        foreach ($foods as $food) {
            Food::create($food);
        }
    }
}
