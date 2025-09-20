<?php

namespace App\Livewire\Alert;

use Livewire\Component;
use Masmerise\Toaster\Toaster;

class AlertBox extends Component
{
    public $message;
    public $type;
    public $icon;
    public function render()
    {
        return view('livewire.alert.alert-box');
    }
}
