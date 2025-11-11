<?php

namespace App\Http\Livewire;

use Livewire\Component;

class ProgressSection extends Component
{
    public function render()
    {
        return view('livewire.progress-section')
            ->layout('layouts.app'); // ✅ Correct path
    }
}
