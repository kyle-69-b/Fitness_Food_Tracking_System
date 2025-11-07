<?php

namespace App\Livewire;

use Livewire\Component;

class AddMealSection extends Component
{
    public function render()
    {
        return view('livewire.add-meal-section')
            ->layout('layouts.app'); // ✅ Correct path
    }
}
