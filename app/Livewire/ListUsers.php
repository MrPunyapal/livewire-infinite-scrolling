<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class ListUsers extends Component
{
    use WithPagination;

    public $perPage = 12;
    public $offset = 0;

    public function render()
    {
        $users = User::simplePaginate($this->offset);

        return view('livewire.list-users', [
            'users' => $users,
        ]);
    }

    public function loadMore()
    {
        $this->offset += $this->perPage;
    }
}
