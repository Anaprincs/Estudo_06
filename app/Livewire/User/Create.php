<?php

namespace App\Livewire\User;

use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Create extends Component
{
public $name;
public $email;
public $password;

protected $rules =[
    'name' => 'required'
];

protected $messages =[
'name.required' => 'Este campo é obrigatorio'
];

public function store(){
    $this->validate();
    User::create([
        'name' => $this->name,
        'email' => $this->emal,
        'password' => Hash::make($this->password)

    ]);

    session()->flash('success', 'Cadastrado');
}

    public function render()
    {
        return view('livewire.user.create');
    }
}
