<?php

use App\Livewire\List1Users;
use Illuminate\Support\Facades\Route;

Route::get('/users', List1Users::class);

Route::livewire('/', 'pages::list-users');
