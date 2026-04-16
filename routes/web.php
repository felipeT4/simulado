<?php

use App\Livewire\Produto;
use App\Livewire\Produto\Create;
use Illuminate\Support\Facades\Route;


Route::get('/produto/create', Create::class)-> name ('produto.create');

