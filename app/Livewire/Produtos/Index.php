<?php

namespace App\Livewire\Produtos;

use App\Models\Produtos;
use Livewire\Component;

class Index extends Component
{
public $name;
public $valor;
public $quantidade;

public $search = '';


    public function render()
    {
        $produtos = Produtos::where('name', 'like', '%'.$this->search.'%')->get();
        return view('livewire.produtos.index',compact('produtos'));
    }

    public function delete($id){
        $produto =  Produtos::find($id);
        if($produto){
            $produto->delete();
            session()->flash('success', 'Excluido');
        }
    }
}
