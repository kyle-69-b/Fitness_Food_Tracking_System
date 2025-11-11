<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\ProgressLog;

class DetailedReport extends Component
{
    public $reports;

    public function mount()
    {
        // Fetch all progress logs (you can later limit or paginate)
        $this->reports = ProgressLog::orderBy('date', 'desc')->get();
    }

    public function render()
    {
        return view('livewire.detailed-report', [
            'reports' => $this->reports,
        ])->layout('layouts.app');
    }
}
