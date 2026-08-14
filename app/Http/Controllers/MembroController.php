<?php

namespace App\Http\Controllers;

use App\Models\Membro;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MembroController extends Controller
{
    public function index(Request $request)
    {
        $query = Membro::query();

        // Busca por nome, e-mail ou telefone
        if ($request->filled('busca')) {
            $busca = $request->input('busca');

            $query->where(function ($q) use ($busca) {
                $q->where('nome_completo', 'like', "%{$busca}%")
                    ->orWhere('email', 'like', "%{$busca}%")
                    ->orWhere('telefone', 'like', "%{$busca}%");
            });
        }

        // Filtro por status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $membros = $query
            ->orderBy('nome_completo')
            ->paginate(15)
            ->withQueryString();

        return view('membros.index', compact('membros'));
    }

    public function create()
    {
        return view('membros.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome_completo' => ['required', 'string', 'max:255'],
            'data_nascimento' => ['required', 'date'],
            'email' => ['required', 'email', 'max:255', 'unique:membros,email'],
            'telefone' => ['required', 'string', 'max:30'],
            'data_batismo' => ['nullable', 'date'],
            'status' => [
                'required',
                Rule::in(['ativo', 'inativo', 'transferido']),
            ],

            // Novos campos
            'estado_civil' => [
                'nullable',
                Rule::in(['solteiro', 'casado', 'viuvo', 'divorciado']),
            ],

            'sexo' => [
                'nullable',
                Rule::in(['masculino', 'feminino']),
            ],

            'cargo_eclesiastico' => [
                'nullable',
                'string',
                'max:255',
            ],

            'data_conversao' => [
                'nullable',
                'date',
            ],

            'bairro' => [
                'nullable',
                'string',
                'max:255',
            ],

            'observacoes' => [
                'nullable',
                'string',
            ],
        ]);

        Membro::create($dados);

        return redirect()
            ->route('membros.index')
            ->with('success', 'Membro cadastrado com sucesso.');
    }

    public function edit(Membro $membro)
    {
        return view('membros.edit', compact('membro'));
    }

    public function update(Request $request, Membro $membro)
    {
        $dados = $request->validate([
            'nome_completo' => ['required', 'string', 'max:255'],
            'data_nascimento' => ['required', 'date'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('membros', 'email')->ignore($membro->id),
            ],

            'telefone' => ['required', 'string', 'max:30'],
            'data_batismo' => ['nullable', 'date'],

            'status' => [
                'required',
                Rule::in(['ativo', 'inativo', 'transferido']),
            ],

            // Novos campos
            'estado_civil' => [
                'nullable',
                Rule::in(['solteiro', 'casado', 'viuvo', 'divorciado']),
            ],

            'sexo' => [
                'nullable',
                Rule::in(['masculino', 'feminino']),
            ],

            'cargo_eclesiastico' => [
                'nullable',
                'string',
                'max:255',
            ],

            'data_conversao' => [
                'nullable',
                'date',
            ],

            'bairro' => [
                'nullable',
                'string',
                'max:255',
            ],

            'observacoes' => [
                'nullable',
                'string',
            ],
        ]);

        $membro->update($dados);

        return redirect()
            ->route('membros.show', $membro)
            ->with('success', 'Membro atualizado com sucesso.');
    }

    public function destroy(Membro $membro)
    {
        $membro->delete();

        return redirect()
            ->route('membros.index')
            ->with('success', 'Membro excluído com sucesso.');
    }

    public function show(Membro $membro)
    {
        return view('membros.show', compact('membro'));
    }
}
