<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membro extends Model
{
    protected $table = 'membros';

    public $timestamps = false;

    protected $fillable = [
        'nome_completo',
        'data_nascimento',
        'email',
        'telefone',
        'data_batismo',
        'status',
        'estado_civil',
        'sexo',
        'cargo_eclesiastico',
        'data_conversao',
        'bairro',
        'observacoes',
    ];

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'data_batismo' => 'date',
            'data_conversao' => 'date',
            'data_cadastro' => 'datetime',
        ];
    }
}
