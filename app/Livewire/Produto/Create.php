<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class Create extends Component
{
    public $nome;
    public $valor;
    public $quantidade;
    public $estoque_minimo;
    public $descricao;

    public function Store()
     {
        Produto::create([
            'nome' => $this->nome,
            'valor' => $this->valor,
            'quantidade' => $this->quantidade,
            'estoque_minimo' => $this->estoque_minimo,
            'descricao' => $this->descricao,

        ]);
 
        return session()->flash('sucess', 'cadastrado');
    }


    
    public function render()
    {
        return view('livewire.produto.create');
    }

};