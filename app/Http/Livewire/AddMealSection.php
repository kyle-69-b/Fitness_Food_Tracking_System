<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Food;

class AddMealSection extends Component
{
    public $search = '';
    public $foods;

    public function mount()
    {
        $this->foods = Food::orderBy('name')->get();
    }

    public function updatedSearch()
    {
        if ($this->search) {
            $this->foods = Food::where('name', 'like', '%' . $this->search . '%')
                ->orderBy('name')
                ->get();
        } else {
            $this->foods = Food::orderBy('name')->get();
        }
    }

    public function render()
    {
        return view('livewire.add-meal-section')
            ->layout('layouts.app'); // only if you want to use the main layout
    }
}

