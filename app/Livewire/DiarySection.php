<?php

namespace App\Livewire;

use Livewire\Component;

class DiarySection extends Component
{
    public function render()
    {
        return view('livewire.diary-section')
            ->layout('layouts.app'); // ✅ Correct path
    }
}
