<?php

namespace App\Livewire;

use Livewire\Component;

class HeadingBlock extends Component
{
    public $heading_title;
    public function render()
    {
        return view('livewire.heading-block');
    }
}
