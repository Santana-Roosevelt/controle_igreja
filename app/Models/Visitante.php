<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitante extends Model
{
    use HasFactory;

    protected $table = 'visitantes';

    protected $fillable = [
        'nome_completo',
        'telefone',
        'email',
        'data_nascimento',
        'sexo',
        'estado_civil',
        'bairro',
        'data_visita',
        'quem_convidou',
        'status_acompanhamento',
        'decisao_cristo',
        'observacoes',
    ];

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'data_visita' => 'date',
            'decisao_cristo' => 'boolean',
        ];
    }
}