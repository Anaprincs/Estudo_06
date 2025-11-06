<?php

namespace App\Livewire\Produtos;

use App\Models\Produtos;
use Livewire\Component;

class Edit extends Component
{

public $name;
public $valor;
public $quantidade;



public function mount($id)
    { // tras os dados
        $produto = Produtos::find($id);
        $this->name = $produto->name;
        $this->valor = $produto->valor;
        $this->quantidade = $produto->quantidade;
    }

    public function update()
    {
        $produto = Produtos::find($this->id);
        $produto->update([
            'name'=> $produto->name,
            'valor'=> $produto->valor,
            'quantidade' => $produto->quantidade
        ]);


        session()->flash('success', 'Atualizado');
    }

    public function render()
    {
        return view('livewire.produtos.edit');
    }
}
