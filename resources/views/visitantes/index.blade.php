@extends('layouts.app')

@section('title', 'Visitantes')
@section('header-subtitle', 'Consulte e gerencie os visitantes cadastrados')

@section('content')

<div class="mx-auto max-w-7xl">

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

    <div>
        <h1 class="text-2xl font-bold text-slate-900">
            Visitantes
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Gerencie os visitantes e acompanhe o contato realizado pela igreja.
        </p>
    </div>

    <a
        href="{{ route('visitantes.create') }}"
        class="inline-flex items-center justify-center gap-2
                   rounded-lg bg-slate-900 px-4 py-2.5
                   text-sm font-semibold text-white shadow-sm
                   transition hover:bg-slate-800">

        <svg
            class="h-5 w-5"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24">

            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 4v16m8-8H4" />
        </svg>

        Novo Visitante
    </a>

</div>


@if (session('success'))

<div
    class="mb-6 rounded-xl border border-emerald-200
                   bg-emerald-50 px-4 py-3
                   text-sm text-emerald-700">

    {{ session('success') }}

</div>

@endif


{{-- FILTROS --}}
<div
    class="mb-6 rounded-xl border border-slate-200
               bg-white p-5 shadow-sm">

    <form
        method="GET"
        action="{{ route('visitantes.index') }}"
        class="flex flex-col gap-4 lg:flex-row lg:items-end">

        {{-- Busca --}}
        <div class="min-w-0 flex-1">

            <label
                for="busca"
                class="mb-2 block text-sm font-medium text-slate-700">

                Buscar visitante
            </label>

            <input
                id="busca"
                name="busca"
                type="text"
                value="{{ request('busca') }}"
                placeholder="Nome, e-mail, telefone ou quem convidou..."
                class="w-full rounded-lg border border-slate-300
                           px-4 py-2.5 text-sm
                           focus:border-yellow-500
                           focus:outline-none
                           focus:ring-2 focus:ring-yellow-500/20">

        </div>


        {{-- Status --}}
        <div class="w-full lg:w-56">

            <label
                for="status_acompanhamento"
                class="mb-2 block text-sm font-medium text-slate-700">

                Acompanhamento
            </label>

            <select
                id="status_acompanhamento"
                name="status_acompanhamento"
                class="w-full rounded-lg border border-slate-300
                           px-4 py-2.5 text-sm
                           focus:border-yellow-500
                           focus:outline-none
                           focus:ring-2 focus:ring-yellow-500/20">

                <option value="">
                    Todos
                </option>

                <option
                    value="pendente"
                    @selected(request('status_acompanhamento')==='pendente' )>
                    Pendente
                </option>

                <option
                    value="em_contato"
                    @selected(request('status_acompanhamento')==='em_contato' )>
                    Em contato
                </option>

                <option
                    value="finalizado"
                    @selected(request('status_acompanhamento')==='finalizado' )>
                    Finalizado
                </option>

            </select>

        </div>


        {{-- Decisão --}}
        <div class="w-full lg:w-56">

            <label
                for="decisao_cristo"
                class="mb-2 block text-sm font-medium text-slate-700">

                Decisão por Cristo
            </label>

            <select
                id="decisao_cristo"
                name="decisao_cristo"
                class="w-full rounded-lg border border-slate-300
                           px-4 py-2.5 text-sm
                           focus:border-yellow-500
                           focus:outline-none
                           focus:ring-2 focus:ring-yellow-500/20">

                <option value="">
                    Todos
                </option>

                <option
                    value="1"
                    @selected(request('decisao_cristo')==='1' )>
                    Sim
                </option>

                <option
                    value="0"
                    @selected(request('decisao_cristo')==='0' )>
                    Não
                </option>

            </select>

        </div>


        <div class="flex w-full gap-2 lg:w-auto">

            <button
                type="submit"
                class="inline-flex flex-1 items-center justify-center rounded-lg bg-slate-900 px-5 py-2.5
                           text-sm font-semibold text-white
                           hover:bg-slate-800 lg:flex-none">

                Filtrar
            </button>

            @if (
            request()->filled('busca') ||
            request()->filled('status_acompanhamento') ||
            request()->has('decisao_cristo')
            )

            <a
                href="{{ route('visitantes.index') }}"
                class="inline-flex flex-1 items-center justify-center rounded-lg border border-slate-300
                               px-5 py-2.5 text-sm font-semibold
                               text-slate-600 hover:bg-slate-50 lg:flex-none">

                Limpar
            </a>

            @endif

        </div>

    </form>

</div>


{{-- TABELA --}}
<div
    class="overflow-hidden rounded-xl
               border border-slate-200 bg-white shadow-sm">

    <div
        class="flex flex-col gap-3 border-b border-slate-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">

        <div>

            <h2 class="font-semibold text-slate-900">
                Visitantes cadastrados
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                {{ $visitantes->total() }}
                {{ $visitantes->total() === 1 ? 'visitante encontrado' : 'visitantes encontrados' }}.
            </p>

        </div>

        <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
            {{ $visitantes->total() }} {{ $visitantes->total() === 1 ? 'visitante' : 'visitantes' }}
        </span>

    </div>


    <div class="overflow-hidden md:overflow-x-auto">

        <table class="member-table min-w-full">

            <thead class="bg-slate-50">

                <tr class="border-b border-slate-200">

                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                        Visitante
                    </th>

                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                        Visita
                    </th>

                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                        Acompanhamento
                    </th>

                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                        Decisão
                    </th>

                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-slate-500">
                        Ações
                    </th>

                </tr>

            </thead>


            <tbody class="divide-y divide-slate-100">

                @forelse ($visitantes as $visitante)

                <tr class="transition hover:bg-slate-50">

                    <td class="member-primary px-5 py-4">

                        <div class="flex min-w-0 items-center gap-3">

                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center
                                               rounded-full bg-slate-100
                                               text-sm font-semibold text-slate-600">

                                {{ strtoupper(substr($visitante->nome_completo, 0, 1)) }}

                            </div>

                            <div class="min-w-0">

                                <a
                                    href="{{ route('visitantes.show', $visitante) }}"
                                    class="font-semibold text-slate-900
                                           transition hover:text-yellow-600">

                                    {{ $visitante->nome_completo }}

                                </a>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $visitante->telefone }}
                                </p>

                            </div>

                        </div>

                    </td>


                    <td data-label="Visita" class="px-5 py-4 text-sm text-slate-600">

                        {{ $visitante->data_visita->format('d/m/Y') }}

                        @if ($visitante->quem_convidou)

                        <p class="mt-1 text-xs text-slate-400">
                            Convite: {{ $visitante->quem_convidou }}
                        </p>

                        @endif

                    </td>


                    <td data-label="Acompanhamento" class="px-5 py-4">

                        @php
                        $statusClasses = match ($visitante->status_acompanhamento) {
                        'pendente' =>
                        'bg-amber-50 text-amber-700 ring-amber-600/20',

                        'em_contato' =>
                        'bg-blue-50 text-blue-700 ring-blue-600/20',

                        'finalizado' =>
                        'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                        };

                        $statusTexto = match ($visitante->status_acompanhamento) {
                        'pendente' => 'Pendente',
                        'em_contato' => 'Em contato',
                        'finalizado' => 'Finalizado',
                        };
                        @endphp

                        <span
                            class="inline-flex rounded-full px-2.5 py-1
                                           text-xs font-semibold ring-1 ring-inset
                                           {{ $statusClasses }}">

                            {{ $statusTexto }}

                        </span>

                    </td>


                    <td data-label="Decisão" class="px-5 py-4">

                        @if ($visitante->decisao_cristo)

                        <span
                            class="inline-flex rounded-full
                                               bg-emerald-50 px-2.5 py-1
                                               text-xs font-semibold
                                               text-emerald-700">

                            Sim
                        </span>

                        @else

                        <span class="text-sm text-slate-400">
                            Não
                        </span>

                        @endif

                    </td>


                    <td class="member-actions px-5 py-4">

                        <div class="table-actions">

                            <a
                                href="{{ route('visitantes.show', $visitante) }}"
                                class="rounded-lg border border-slate-200
                                       px-3 py-2 text-sm font-medium
                                       text-slate-700 hover:bg-slate-50">

                                Ver
                            </a>

                            <a
                                href="{{ route('visitantes.edit', $visitante) }}"
                                class="rounded-lg border border-slate-200
                                               px-3 py-2 text-sm font-medium
                                               text-slate-700 hover:bg-slate-50">

                                Editar
                            </a>

                            <form
                                method="POST"
                                action="{{ route('visitantes.destroy', $visitante) }}"
                                onsubmit="return confirm('Deseja realmente excluir este visitante?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="rounded-lg border border-red-200
                                                   px-3 py-2 text-sm font-medium
                                                   text-red-600 hover:bg-red-50">

                                    Excluir
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="px-6 py-14 text-center">

                        <p class="font-semibold text-slate-700">
                            Nenhum visitante encontrado.
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Cadastre um visitante para iniciar o acompanhamento.
                        </p>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    @if ($visitantes->hasPages())

    <div class="border-t border-slate-200 px-5 py-4">

        {{ $visitantes->links() }}

    </div>

    @endif

</div>

</div>

@endsection
