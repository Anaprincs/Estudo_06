<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Movimentacao\Create;
use App\Livewire\Produtos\Edit as ProdutosEdit;
use App\Livewire\Produtos\Index as ProdutosIndex;
use App\Livewire\User\Edit;
use App\Livewire\User\Index;
use App\Models\Movimentacao;
use App\Models\Produtos;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login', Login::class)->name('login');
Route::get('dashboard', Dashboard::class)->middleware('auth')->name('dashboard');
Route::get('user', Index::class)->middleware('auth')->name('index');
Route::get('user/edit{id}', Edit::class)->middleware('auth')->name('user.edit');
//Route::get('create', ::class)->middleware('auth')->name('create');//   

Route::get('index/produtos',ProdutosIndex::class)->middleware('auth')->name('produtoindex');
Route::get('edit/{id}', ProdutosEdit::class)->middleware('auth')->name('produto.edit');
Route::get('movimentacao', Create::class)->middleware('auth')->name('movimentacao');