<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class MoreSection extends Component
{
    public $currentView = ''; // Tracks which section is open
    public $user;

    public function mount()
    {
        // Get the currently authenticated user
        $this->user = Auth::user();
    }

    /**
     * Open a specific section
     */
    public function open($section)
    {
        $this->currentView = $section;
    }

    /**
     * Update the user's profile
     */
    public function updateProfile()
    {
        // Save the updated user info
        $this->user->save();

        // Flash message
        session()->flash('message', 'Profile updated successfully!');

        // Return to main menu
        $this->currentView = '';
    }

    /**
     * Render the component
     */
    public function render()
    {
        // ✅ Specify layout directly for Livewire component
        return view('livewire.more-section')->layout('layouts.app');
    }
}
