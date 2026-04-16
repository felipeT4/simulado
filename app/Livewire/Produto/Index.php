<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class Index extends Component
{
    public function Find($id){
        $produtos = Produto::all();
 
$produto = $produtos->find(1);
    }
    public function render()
    {
        return view('livewire.produto.index');
    }
}
