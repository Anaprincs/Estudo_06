<?php

namespace App\Livewire\Produtos;

use App\Models\Produtos;
use Livewire\Component;

class Create extends Component
{
public $name;
public $valor;
public $quantidade;

protected $rules =[
'nome' => 'required',
'valor' => 'required',
'quantidade' => 'required'
];

protected $messages =[
'name.required' => 'Este campo é obrigatorio',
'valor.required' => 'Este campo é obrigatorio',
'quantidade.required' => 'Este campo é obrigatorio'
];



public function create(){
    $this->validate();
$produto = Produtos::create([
'name' => $this->name,
'valor' => $this->valor,
'quantidade' => $this->quantidade]);

session()->flash('success', 'Cadastrado');

}

    public function render()
    {
        return view('livewire.produtos.create');
    }
}
