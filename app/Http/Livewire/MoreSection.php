<?php

namespace App\Http\Livewire;

use Livewire\Component;

class MoreSection extends Component
{
    public function render()
    {
        return view('livewire.more-section')
            ->layout('layouts.app'); // ✅ Correct path
    }
}
