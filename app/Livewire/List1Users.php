<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class List1Users extends Component
{
    use WithPagination;

    public $perPage = 12;
    public $offset = 0;

    public function render()
    {
        $users = User::offset($this->offset)->limit($this->perPage)->get();

        return view('livewire.list-users', [
            'users' => $users,
        ]);
    }
}
