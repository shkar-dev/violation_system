<?php

namespace App\Livewire\Pages;

use App\Models\Role as ModelsRole;
use Exception;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Role extends Component
{

    public $role;
    public $data;

    public function fetchData()
    {
        $this->data = ModelsRole::all();
    }

    public function mount()
    {
        $this->fetchData();
    }
    public function submit()
    {
        $this->validate([
            'role' => 'required|string|max:255',
        ]);

        // Save the role to the database
        DB::beginTransaction();
        try {

            $role = new ModelsRole();
            $role->role = $this->role;
            $role->save();
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
        $this->role = null;
        $this->fetchData();
    }
    public function render()
    {
        return view('livewire.pages.role');
    }
}
