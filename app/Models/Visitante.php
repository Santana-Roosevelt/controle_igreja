<?php

namespace App\Models;

use App\Models\Membro;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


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
        'membro_id',
        'convertido_em',
    ];

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'data_visita' => 'date',
            'decisao_cristo' => 'boolean',
            'convertido_em' => 'datetime',
        ];
    }

    public function membro(): BelongsTo
    {
        return $this->belongsTo(Membro::class);
    }
}
