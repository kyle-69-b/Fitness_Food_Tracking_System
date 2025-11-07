<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\foods::insert([
        ['name' => 'Apple', 'calories' => 95, 'protein' => 0.5, 'carbs' => 25, 'fat' => 0.3],
        ['name' => 'Rice', 'calories' => 206, 'protein' => 4.2, 'carbs' => 45, 'fat' => 0.4],
        ['name' => 'Chicken Breast', 'calories' => 165, 'protein' => 31, 'carbs' => 0, 'fat' => 3.6],
    ]);
    }
}
