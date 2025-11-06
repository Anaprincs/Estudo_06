<?php

namespace App\Livewire\Movimentacao;

use App\Models\Movimentacao;
use App\Models\Produtos;
use Livewire\Component;

class Create extends Component
{

public $tipo;
public $produtoId;
public $data_movimentacao;
public $quantidade;
public $name;

public function mount($id){
    $movimentacao = Movimentacao::find($id);
    $this->data_movimentacao = $movimentacao->data_movimentacao;
    $this->name = $$movimentacao->produtos->name;
}


public function create(){
    $movimentacao = Movimentacao::create([
        '$tipo' => $this->tipo,
        'produtoId' => $this-> produto->id,
        'data_movimentacao' => now(),
        'quantidade' => $this-> quantidade
    ]);

    session()->flash('success', 'Movimentacao registrada');
}


    public function render()
    {
        return view('livewire.movimentacao.create');
    }
}
