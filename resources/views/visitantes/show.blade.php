@extends('layouts.app')

@section('title', 'Detalhes do Visitante')

@section('content')

{{-- MENSAGEM DE SUCESSO --}}
@if (session('success'))

<div
    class="mb-6 rounded-xl border border-emerald-200
                   bg-emerald-50 px-4 py-3
                   text-sm text-emerald-700">

    {{ session('success') }}

</div>

@endif


{{-- MENSAGEM DE ERRO --}}
@if (session('error'))

<div
    class="mb-6 rounded-xl border border-red-200
                   bg-red-50 px-4 py-3
                   text-sm text-red-700">

    {{ session('error') }}

</div>

@endif

<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

    <div class="flex items-center gap-4">

        <a
            href="{{ route('visitantes.index') }}"
            class="flex h-10 w-10 items-center justify-center
                       rounded-lg border border-slate-200
                       bg-white text-slate-500 transition
                       hover:bg-slate-50 hover:text-slate-900"
            title="Voltar">

            <svg
                class="h-5 w-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24">

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 19l-7-7 7-7" />
            </svg>

        </a>

        <div>

            <h1 class="text-2xl font-bold text-slate-900">
                Ficha do Visitante
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Consulte os dados da visita e o andamento do acompanhamento.
            </p>

        </div>

    </div>


    <div class="flex flex-wrap gap-2">

        @if (!$visitante->membro_id)

        <form
            method="POST"
            action="{{ route('visitantes.tornar-membro', $visitante) }}"
            onsubmit="return confirm('Deseja realmente transformar este visitante em membro?')">

            @csrf

            <button
                type="submit"
                class="inline-flex items-center gap-2
                       rounded-lg bg-emerald-600
                       px-4 py-2.5
                       text-sm font-semibold text-white
                       transition hover:bg-emerald-700">

                Tornar membro

            </button>

        </form>

        @else

        <a
            href="{{ route('membros.show', $visitante->membro_id) }}"
            class="inline-flex items-center gap-2
                   rounded-lg bg-emerald-50
                   px-4 py-2.5
                   text-sm font-semibold text-emerald-700">

            Ver membro

        </a>

        @endif


        <a
            href="{{ route('visitantes.edit', $visitante) }}"
            class="inline-flex items-center gap-2
               rounded-lg border border-slate-300
               bg-white px-4 py-2.5
               text-sm font-semibold text-slate-700
               transition hover:bg-slate-50">

            Editar

        </a>

    </div>

</div>


@php
$statusClasses = match ($visitante->status_acompanhamento) {
'pendente' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
'em_contato' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
'finalizado' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
};

$statusTexto = match ($visitante->status_acompanhamento) {
'pendente' => 'Pendente',
'em_contato' => 'Em contato',
'finalizado' => 'Finalizado',
};
@endphp


{{-- RESUMO --}}
<div class="dashboard-card mb-6">

    <div class="flex flex-col gap-6 md:flex-row md:items-center">

        <div
            class="flex h-20 w-20 shrink-0 items-center justify-center
                       rounded-2xl bg-slate-900
                       text-2xl font-bold text-yellow-400">

            {{ strtoupper(substr($visitante->nome_completo, 0, 1)) }}

        </div>

        <div class="flex-1">

            <div class="flex flex-wrap items-center gap-3">

                <h2 class="text-2xl font-bold text-slate-900">
                    {{ $visitante->nome_completo }}
                </h2>

                <span
                    class="inline-flex rounded-full px-2.5 py-1
                               text-xs font-semibold ring-1 ring-inset
                               {{ $statusClasses }}">

                    {{ $statusTexto }}

                </span>

                @if ($visitante->decisao_cristo)

                <span
                    class="inline-flex rounded-full
                                   bg-emerald-50 px-2.5 py-1
                                   text-xs font-semibold text-emerald-700
                                   ring-1 ring-inset ring-emerald-600/20">

                    Decisão por Cristo

                </span>

                @endif

            </div>

            <p class="mt-2 text-sm text-slate-500">
                Visitante #{{ $visitante->id }}
            </p>

        </div>

    </div>

</div>


<div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

    {{-- DADOS PESSOAIS --}}
    <div class="dashboard-card xl:col-span-2">

        <h3 class="text-lg font-semibold text-slate-900">
            Dados pessoais
        </h3>

        <p class="mt-1 text-sm text-slate-500">
            Informações cadastrais e de contato.
        </p>


        <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Nome completo
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">
                    {{ $visitante->nome_completo }}
                </p>
            </div>


            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Data de nascimento
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">
                    {{ $visitante->data_nascimento
                            ? $visitante->data_nascimento->format('d/m/Y')
                            : 'Não informado' }}
                </p>
            </div>


            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Sexo
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">
                    {{ $visitante->sexo
                            ? ucfirst($visitante->sexo)
                            : 'Não informado' }}
                </p>
            </div>


            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Estado civil
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">

                    @if ($visitante->estado_civil === 'viuvo')
                    Viúvo(a)
                    @elseif ($visitante->estado_civil)
                    {{ ucfirst($visitante->estado_civil) }}(a)
                    @else
                    Não informado
                    @endif

                </p>
            </div>


            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Telefone
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">
                    {{ $visitante->telefone }}
                </p>
            </div>


            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    E-mail
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">
                    {{ $visitante->email ?: 'Não informado' }}
                </p>
            </div>


            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Bairro
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">
                    {{ $visitante->bairro ?: 'Não informado' }}
                </p>
            </div>

        </div>

    </div>


    {{-- ACOMPANHAMENTO --}}
    <div class="dashboard-card">

        <h3 class="text-lg font-semibold text-slate-900">
            Acompanhamento
        </h3>

        <p class="mt-1 text-sm text-slate-500">
            Situação atual do contato com o visitante.
        </p>


        <div class="mt-6 space-y-5">

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Status
                </p>

                <div class="mt-2">

                    <span
                        class="inline-flex rounded-full px-2.5 py-1
                                   text-xs font-semibold ring-1 ring-inset
                                   {{ $statusClasses }}">

                        {{ $statusTexto }}

                    </span>

                </div>

            </div>


            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Decisão por Cristo
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-900">
                    {{ $visitante->decisao_cristo ? 'Sim' : 'Não' }}
                </p>

            </div>

        </div>

    </div>

</div>


{{-- DADOS DA VISITA --}}
<div class="dashboard-card mt-6">

    <h3 class="text-lg font-semibold text-slate-900">
        Dados da visita
    </h3>

    <p class="mt-1 text-sm text-slate-500">
        Informações relacionadas à chegada do visitante.
    </p>


    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">

        <div>

            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                Data da visita
            </p>

            <p class="mt-2 text-sm font-medium text-slate-900">
                {{ $visitante->data_visita->format('d/m/Y') }}
            </p>

        </div>


        <div>

            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                Quem convidou
            </p>

            <p class="mt-2 text-sm font-medium text-slate-900">
                {{ $visitante->quem_convidou ?: 'Não informado' }}
            </p>

        </div>

    </div>

</div>


{{-- OBSERVAÇÕES --}}
@if ($visitante->observacoes)

<div class="dashboard-card mt-6">

    <h3 class="text-lg font-semibold text-slate-900">
        Observações
    </h3>

    <p class="mt-1 text-sm text-slate-500">
        Informações adicionais registradas pela secretaria.
    </p>

    <div
        class="mt-5 rounded-xl border border-slate-200
                       bg-slate-50 p-5">

        <p class="whitespace-pre-line text-sm leading-6 text-slate-700">{{ $visitante->observacoes }}</p>

    </div>

</div>

@endif


{{-- HISTÓRICO VISUAL --}}
<div class="dashboard-card mt-6">

    <h3 class="text-lg font-semibold text-slate-900">
        Histórico do acompanhamento
    </h3>

    <p class="mt-1 text-sm text-slate-500">
        Resumo das informações já registradas.
    </p>


    <div class="mt-6">

        <div class="relative border-l-2 border-slate-200 pl-6">

            <div class="relative pb-6">

                <span
                    class="absolute -left-[31px] top-1
                               h-3 w-3 rounded-full
                               bg-slate-900 ring-4 ring-white">
                </span>

                <p class="text-sm font-semibold text-slate-800">
                    Visitante cadastrado
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    {{ $visitante->created_at->format('d/m/Y H:i') }}
                </p>

            </div>


            <div class="relative pb-6">

                <span
                    class="absolute -left-[31px] top-1
                               h-3 w-3 rounded-full
                               bg-blue-500 ring-4 ring-white">
                </span>

                <p class="text-sm font-semibold text-slate-800">
                    Situação atual: {{ $statusTexto }}
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Última atualização:
                    {{ $visitante->updated_at->format('d/m/Y H:i') }}
                </p>

            </div>


            @if ($visitante->decisao_cristo)

            <div class="relative">

                <span
                    class="absolute -left-[31px] top-1
                                   h-3 w-3 rounded-full
                                   bg-emerald-500 ring-4 ring-white">
                </span>

                <p class="text-sm font-semibold text-slate-800">
                    Decisão por Cristo registrada
                </p>

            </div>

            @endif

        </div>

    </div>

</div>

@endsection