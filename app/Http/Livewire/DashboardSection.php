<?php

namespace App\Http\Livewire;

use Livewire\Component;

class DashboardSection extends Component
{
    public function render()
    {
        return view('livewire.dashboard-section')
            ->layout('layouts.app');
    }
}
