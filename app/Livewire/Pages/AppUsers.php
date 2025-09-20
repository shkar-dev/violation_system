<?php

namespace App\Livewire\Pages;

use App\Models\User;
use Livewire\Component;

class AppUsers extends Component
{
    public $data;
    public $allUsers;
    public function mount()
    {
        $this->data = \App\Models\Role::all();
        $this->allUsers = User::all();
    }



    public function render()
    {
        return view('livewire.pages.app-users');
    }
}
