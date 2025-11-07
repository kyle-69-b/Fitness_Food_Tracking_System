<?php

namespace App\Livewire;

use Livewire\Component;

class DashboardSection extends Component
{
    public function render()
    {
        return view('livewire.dashboard-section')
            ->layout('layouts.app'); // use your layout here
    }
}
