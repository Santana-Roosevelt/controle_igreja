<?php

namespace App\Http\Controllers;

use App\Models\Membro;
use Illuminate\Support\Facades\DB;
use App\Models\Visitante;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VisitanteController extends Controller
{
    public function index(Request $request)
    {
        $query = Visitante::query();

        if ($request->filled('busca')) {
            $busca = $request->input('busca');

            $query->where(function ($q) use ($busca) {
                $q->where('nome_completo', 'like', "%{$busca}%")
                    ->orWhere('email', 'like', "%{$busca}%")
                    ->orWhere('telefone', 'like', "%{$busca}%")
                    ->orWhere('quem_convidou', 'like', "%{$busca}%");
            });
        }

        if ($request->filled('status_acompanhamento')) {
            $query->where(
                'status_acompanhamento',
                $request->input('status_acompanhamento')
            );
        }

        if ($request->filled('decisao_cristo')) {
            $query->where(
                'decisao_cristo',
                $request->boolean('decisao_cristo')
            );
        }

        $visitantes = $query
            ->orderByDesc('data_visita')
            ->paginate(15)
            ->withQueryString();

        return view('visitantes.index', compact('visitantes'));
    }

    public function create()
    {
        return view('visitantes.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome_completo' => [
                'required',
                'string',
                'max:255',
            ],

            'telefone' => [
                'required',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:visitantes,email',
            ],

            'data_nascimento' => [
                'nullable',
                'date',
            ],

            'sexo' => [
                'nullable',
                Rule::in([
                    'masculino',
                    'feminino',
                ]),
            ],

            'estado_civil' => [
                'nullable',
                Rule::in([
                    'solteiro',
                    'casado',
                    'divorciado',
                    'viuvo',
                ]),
            ],

            'bairro' => [
                'nullable',
                'string',
                'max:255',
            ],

            'data_visita' => [
                'required',
                'date',
            ],

            'quem_convidou' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status_acompanhamento' => [
                'required',
                Rule::in([
                    'pendente',
                    'em_contato',
                    'finalizado',
                ]),
            ],

            'decisao_cristo' => [
                'nullable',
                'boolean',
            ],

            'observacoes' => [
                'nullable',
                'string',
            ],
        ]);

        $dados['decisao_cristo'] = $request->boolean('decisao_cristo');

        Visitante::create($dados);

        return redirect()
            ->route('visitantes.index')
            ->with('success', 'Visitante cadastrado com sucesso.');
    }

    public function edit(Visitante $visitante)
    {
        return view('visitantes.edit', compact('visitante'));
    }

    public function update(Request $request, Visitante $visitante)
    {
        $dados = $request->validate([
            'nome_completo' => [
                'required',
                'string',
                'max:255',
            ],

            'telefone' => [
                'required',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('visitantes', 'email')
                    ->ignore($visitante->id),
            ],

            'data_nascimento' => [
                'nullable',
                'date',
            ],

            'sexo' => [
                'nullable',
                Rule::in([
                    'masculino',
                    'feminino',
                ]),
            ],

            'estado_civil' => [
                'nullable',
                Rule::in([
                    'solteiro',
                    'casado',
                    'divorciado',
                    'viuvo',
                ]),
            ],

            'bairro' => [
                'nullable',
                'string',
                'max:255',
            ],

            'data_visita' => [
                'required',
                'date',
            ],

            'quem_convidou' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status_acompanhamento' => [
                'required',
                Rule::in([
                    'pendente',
                    'em_contato',
                    'finalizado',
                ]),
            ],

            'decisao_cristo' => [
                'nullable',
                'boolean',
            ],

            'observacoes' => [
                'nullable',
                'string',
            ],
        ]);

        $dados['decisao_cristo'] = $request->boolean('decisao_cristo');

        $visitante->update($dados);

        return redirect()
            ->route('visitantes.index')
            ->with('success', 'Visitante atualizado com sucesso.');
    }

    public function destroy(Visitante $visitante)
    {
        $visitante->delete();

        return redirect()
            ->route('visitantes.index')
            ->with('success', 'Visitante excluído com sucesso.');
    }

    public function show(Visitante $visitante)
    {
        return view('visitantes.show', compact('visitante'));
    }

    public function tornarMembro(Visitante $visitante)
{
    if ($visitante->membro_id) {
        return back()->with(
            'error',
            'Este visitante já foi convertido em membro.'
        );
    }

    if (!$visitante->email) {
        return back()->with(
            'error',
            'Informe o e-mail do visitante antes de torná-lo membro.'
        );
    }

    if (!$visitante->data_nascimento) {
        return back()->with(
            'error',
            'Informe a data de nascimento antes de torná-lo membro.'
        );
    }

    $membroJaExiste = Membro::query()
        ->where('email', $visitante->email)
        ->where('nome_completo', $visitante->nome_completo)
        ->whereDate('data_nascimento', $visitante->data_nascimento)
        ->exists();

    if ($membroJaExiste) {
        return back()->with(
            'error',
            'Já existe um membro cadastrado com estes dados.'
        );
    }

    DB::transaction(function () use ($visitante) {

        $membro = Membro::create([
            'nome_completo' => $visitante->nome_completo,
            'data_nascimento' => $visitante->data_nascimento,
            'email' => $visitante->email,
            'telefone' => $visitante->telefone,

            'sexo' => $visitante->sexo,
            'estado_civil' => $visitante->estado_civil,
            'bairro' => $visitante->bairro,

            'status' => 'ativo',
        ]);

        $visitante->update([
            'membro_id' => $membro->id,
            'convertido_em' => now(),
            'status_acompanhamento' => 'finalizado',
        ]);
    });

    return redirect()
        ->route('visitantes.show', $visitante)
        ->with(
            'success',
            'Visitante convertido em membro com sucesso.'
        );
}
}
