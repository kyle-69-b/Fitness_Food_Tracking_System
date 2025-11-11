<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Food;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // === Seed Test User ===
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'), // default password
            ]
        );

        // === Seed Foods ===
        $foods = [
            ['name' => 'Apple', 'calories' => 95, 'protein' => 0, 'carbs' => 25, 'fat' => 0],
            ['name' => 'Banana', 'calories' => 105, 'protein' => 1, 'carbs' => 27, 'fat' => 0],
            ['name' => 'Chicken Breast (100g)', 'calories' => 165, 'protein' => 31, 'carbs' => 0, 'fat' => 3],
            ['name' => 'Rice (100g cooked)', 'calories' => 130, 'protein' => 2, 'carbs' => 28, 'fat' => 0],
            ['name' => 'Egg (1 large)', 'calories' => 70, 'protein' => 6, 'carbs' => 1, 'fat' => 5],
        ];

        foreach ($foods as $food) {
            Food::firstOrCreate(
                ['name' => $food['name']],
                [
                    'calories' => $food['calories'],
                    'protein' => $food['protein'],
                    'carbs' => $food['carbs'],
                    'fat' => $food['fat'],
                ]
            );
        }
    }
}
