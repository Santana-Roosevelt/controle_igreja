@extends('layouts.app')

@section('title', 'Membros')
@section('header-subtitle', 'Consulte e gerencie os membros cadastrados')

@section('content')
    <div class="mx-auto max-w-7xl">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Membros</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Consulte e gerencie os membros cadastrados na igreja.
                </p>
            </div>

            <a
                href="{{ route('membros.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Novo membro
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="mb-6 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <form method="GET" action="{{ route('membros.index') }}" class="flex flex-col gap-4 lg:flex-row lg:items-end">
                <div class="min-w-0 flex-1">
                    <label for="busca" class="mb-2 block text-sm font-medium text-slate-700">Buscar membro</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input
                            id="busca"
                            name="busca"
                            type="search"
                            value="{{ request('busca') }}"
                            placeholder="Nome, e-mail ou telefone..."
                            class="w-full rounded-lg border border-slate-300 py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 transition focus:border-yellow-500 focus:outline-none focus:ring-2 focus:ring-yellow-500/20"
                        >
                    </div>
                </div>

                <div class="w-full lg:w-56">
                    <label for="status" class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                    <select
                        id="status"
                        name="status"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm text-slate-700 focus:border-yellow-500 focus:outline-none focus:ring-2 focus:ring-yellow-500/20"
                    >
                        <option value="">Todos os status</option>
                        <option value="ativo" @selected(request('status') === 'ativo')>Ativos</option>
                        <option value="inativo" @selected(request('status') === 'inativo')>Inativos</option>
                        <option value="transferido" @selected(request('status') === 'transferido')>Transferidos</option>
                    </select>
                </div>

                <div class="flex w-full gap-2 lg:w-auto">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 lg:flex-none">
                        Filtrar
                    </button>

                    @if (request()->filled('busca') || request()->filled('status'))
                        <a href="{{ route('membros.index') }}" class="inline-flex flex-1 items-center justify-center rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 lg:flex-none">
                            Limpar
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <div>
                    <h2 class="font-semibold text-slate-900">Membros cadastrados</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ $membros->total() }} {{ $membros->total() === 1 ? 'membro encontrado' : 'membros encontrados' }}.
                    </p>
                </div>
                <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                    {{ $membros->total() }} {{ $membros->total() === 1 ? 'membro' : 'membros' }}
                </span>
            </div>

            <div class="overflow-hidden md:overflow-x-auto">
                <table class="member-table min-w-full">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-200">
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Membro</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Contato</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Batismo</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Ações</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($membros as $membro)
                            <tr class="transition hover:bg-slate-50">
                                <td class="member-primary px-5 py-4">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-semibold text-slate-600">
                                            {{ mb_strtoupper(mb_substr($membro->nome_completo, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('membros.show', $membro) }}" class="block break-words font-semibold text-slate-900 transition hover:text-yellow-600">
                                                {{ $membro->nome_completo }}
                                            </a>
                                            <p class="mt-1 text-xs text-slate-400">Membro #{{ $membro->id }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td data-label="Contato" class="px-5 py-4">
                                    <div class="min-w-0">
                                        <p class="break-all text-sm text-slate-700 md:break-normal">{{ $membro->email }}</p>
                                        <p class="mt-1 text-xs text-slate-400">{{ $membro->telefone }}</p>
                                    </div>
                                </td>

                                <td data-label="Batismo" class="px-5 py-4 text-sm text-slate-600">
                                    {{ $membro->data_batismo?->format('d/m/Y') ?? 'Não informado' }}
                                </td>

                                <td data-label="Status" class="px-5 py-4">
                                    @php
                                        $statusClasses = match ($membro->status) {
                                            'ativo' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                            'inativo' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
                                            'transferido' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                            default => 'bg-slate-100 text-slate-600 ring-slate-500/20',
                                        };
                                    @endphp
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses }}">
                                        {{ ucfirst($membro->status) }}
                                    </span>
                                </td>

                                <td class="member-actions px-5 py-4">
                                    <div class="table-actions">
                                        <a href="{{ route('membros.show', $membro) }}" title="Ver detalhes" class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">Ver</a>
                                        <a href="{{ route('membros.edit', $membro) }}" title="Editar membro" class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">Editar</a>
                                        <form method="POST" action="{{ route('membros.destroy', $membro) }}" onsubmit="return confirm('Deseja realmente excluir este membro?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Excluir membro" class="inline-flex items-center justify-center rounded-lg border border-red-200 px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="member-empty px-6 py-16 text-center">
                                    <h3 class="font-semibold text-slate-800">Nenhum membro encontrado</h3>
                                    <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">
                                        {{ request()->filled('busca') || request()->filled('status') ? 'Nenhum registro corresponde aos filtros utilizados.' : 'Ainda não existem membros cadastrados no sistema.' }}
                                    </p>
                                    <a href="{{ request()->filled('busca') || request()->filled('status') ? route('membros.index') : route('membros.create') }}" class="mt-4 inline-flex text-sm font-semibold text-slate-700 hover:text-slate-900">
                                        {{ request()->filled('busca') || request()->filled('status') ? 'Limpar filtros' : 'Cadastrar primeiro membro →' }}
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($membros->hasPages())
                <div class="border-t border-slate-200 px-4 py-4 sm:px-5">
                    {{ $membros->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
