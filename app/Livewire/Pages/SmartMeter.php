<?php

namespace App\Livewire\Pages;

use App\Models\Meter;
use Livewire\Component;

class SmartMeter extends Component
{
    public $data;

    public function mount()
    {
        $this->data = Meter::all();
    }

    public function render()
    {
        return view('livewire.pages.smart-meter');
    }
}
