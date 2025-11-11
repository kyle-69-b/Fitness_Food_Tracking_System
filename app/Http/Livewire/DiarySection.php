<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Meal;

class DiarySection extends Component
{
    public $mealsByType = [];

    public function mount()
    {
        $this->loadMeals();
    }

    public function loadMeals()
    {
        $meals = Meal::with('food')
            ->whereDate('date', now())
            // ->where('user_id', auth()->id()) // uncomment if using users
            ->get();

        $this->mealsByType = $meals->groupBy('meal_type')->map(function($group) {
            return $group->map(function($meal) {
                return [
                    'id' => $meal->id,
                    'name' => $meal->food->name,
                    'calories' => $meal->food->calories
                ];
            })->toArray();
        })->toArray();
    }

    public function removeMeal($mealId)
    {
        Meal::find($mealId)?->delete();
        $this->loadMeals();
    }

    public function render()
    {
        return view('livewire.diary-section')
            ->layout('layouts.app');
    }
}
