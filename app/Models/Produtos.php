<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produtos extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'valor',
        'quantidade',
        'quantidade_minima'
    ];

    public function movimentacao()
    {
        return $this->hasOne(Movimentacao::class);
    }
}
