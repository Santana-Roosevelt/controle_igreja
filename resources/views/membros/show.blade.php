@extends('layouts.app')

@section('title', 'Detalhes do Membro')

@section('content')

{{-- =========================================================
        CABEÇALHO
    ========================================================== --}}
<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

    <div class="flex min-w-0 items-center gap-3 sm:gap-4">

        <a
            href="{{ route('membros.index') }}"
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

        <div class="min-w-0">

            <h1 class="text-xl font-bold text-slate-900 sm:text-2xl">
                Ficha do Membro
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Consulte as informações e o histórico deste membro.
            </p>

        </div>

    </div>


    <div class="flex w-full gap-2 lg:w-auto">

        <a
            href="{{ route('membros.edit', $membro) }}"
            class="inline-flex w-full items-center justify-center gap-2 lg:w-auto
                       rounded-lg border border-slate-300
                       bg-white px-4 py-2.5
                       text-sm font-semibold text-slate-700
                       transition hover:bg-slate-50">

            <svg
                class="h-4 w-4"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24">

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.5-8.5a2.121 2.121 0 013 3L12 16l-4 1 1-4 8.5-8.5z" />

            </svg>

            Editar
        </a>

    </div>

</div>


{{-- =========================================================
        RESUMO DO MEMBRO
    ========================================================== --}}
<div class="dashboard-card mb-6">

    <div class="flex flex-col gap-6 md:flex-row md:items-center">

        {{-- Avatar --}}
        <div
            class="flex h-20 w-20 shrink-0 items-center justify-center
                       rounded-2xl bg-slate-900
                       text-2xl font-bold text-yellow-400">

            {{ strtoupper(substr($membro->nome_completo, 0, 1)) }}

        </div>


        <div class="min-w-0 flex-1">

            <div class="flex flex-wrap items-center gap-3">

                <h2 class="break-words text-xl font-bold text-slate-900 sm:text-2xl">
                    {{ $membro->nome_completo }}
                </h2>

                @php
                $statusClasses = match ($membro->status) {
                'ativo' =>
                'bg-emerald-50 text-emerald-700 ring-emerald-600/20',

                'inativo' =>
                'bg-slate-100 text-slate-600 ring-slate-500/20',

                'transferido' =>
                'bg-amber-50 text-amber-700 ring-amber-600/20',
                };
                @endphp

                <span
                    class="inline-flex rounded-full px-2.5 py-1
                               text-xs font-semibold ring-1 ring-inset
                               {{ $statusClasses }}">

                    {{ ucfirst($membro->status) }}

                </span>

            </div>

            <p class="mt-2 text-sm text-slate-500">
                Membro #{{ $membro->id }}
            </p>

        </div>

    </div>

</div>


{{-- =========================================================
        GRID PRINCIPAL
    ========================================================== --}}
<div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

    {{-- =====================================================
            DADOS PESSOAIS
        ====================================================== --}}
    <div class="dashboard-card xl:col-span-2">

        <div class="mb-6">

            <h3 class="text-lg font-semibold text-slate-900">
                Dados pessoais
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Informações principais do cadastro.
            </p>

        </div>


        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            {{-- Nome --}}
            <div>

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Nome completo
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">
                    {{ $membro->nome_completo }}
                </p>

            </div>


            {{-- Nascimento --}}
            <div>

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Data de nascimento
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">
                    {{ $membro->data_nascimento->format('d/m/Y') }}
                </p>

            </div>


            {{-- E-mail --}}
            <div>

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    E-mail
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">
                    {{ $membro->email }}
                </p>

            </div>


            {{-- Telefone --}}
            <div>

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Telefone
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">
                    {{ $membro->telefone }}
                </p>

            </div>


            {{-- Batismo --}}
            <div>

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Data de batismo
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">

                    @if ($membro->data_batismo)

                    {{ $membro->data_batismo->format('d/m/Y') }}

                    @else

                    <span class="text-slate-400">
                        Não informado
                    </span>

                    @endif

                </p>

            </div>

            {{-- Sexo --}}
            <div>

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Sexo
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">
                    {{ $membro->sexo ? ucfirst($membro->sexo) : 'Não informado' }}
                </p>

            </div>


            {{-- Estado civil --}}
            <div>

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Estado civil
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">

                    @if ($membro->estado_civil === 'viuvo')
                    Viúvo(a)
                    @elseif ($membro->estado_civil)
                    {{ ucfirst($membro->estado_civil) }}(a)
                    @else
                    Não informado
                    @endif

                </p>

            </div>


            {{-- Bairro --}}
            <div>

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Bairro
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">
                    {{ $membro->bairro ?: 'Não informado' }}
                </p>

            </div>


            {{-- Cadastro --}}
            <div>

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Cadastrado em
                </p>

                <p class="mt-2 text-sm font-medium text-slate-900">

                    @if ($membro->data_cadastro)

                    {{ $membro->data_cadastro->format('d/m/Y H:i') }}

                    @else

                    <span class="text-slate-400">
                        Não informado
                    </span>

                    @endif

                </p>

            </div>

        </div>

    </div>


    {{-- =====================================================
            SITUAÇÃO ECLESIÁSTICA
        ====================================================== --}}
    <div class="dashboard-card">

        <h3 class="text-lg font-semibold text-slate-900">
            Situação eclesiástica
        </h3>

        <p class="mt-1 text-sm text-slate-500">
            Resumo da situação atual.
        </p>


        <div class="mt-6 space-y-5">

            {{-- Cargo eclesiástico --}}
            <div
                class="rounded-xl border border-slate-200
           bg-slate-50 p-4">

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Cargo eclesiástico
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-900">
                    {{ $membro->cargo_eclesiastico ?: 'Não informado' }}
                </p>

            </div>


            {{-- Conversão --}}
            <div
                class="rounded-xl border border-slate-200
           bg-slate-50 p-4">

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Data de conversão
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-900">

                    @if ($membro->data_conversao)

                    {{ $membro->data_conversao->format('d/m/Y') }}

                    @else

                    Não informado

                    @endif

                </p>

            </div>

            <div
                class="rounded-xl border border-slate-200
                           bg-slate-50 p-4">

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Status
                </p>

                <div class="mt-2">

                    <span
                        class="inline-flex rounded-full px-2.5 py-1
                                   text-xs font-semibold ring-1 ring-inset
                                   {{ $statusClasses }}">

                        {{ ucfirst($membro->status) }}

                    </span>

                </div>

            </div>


            <div
                class="rounded-xl border border-slate-200
                           bg-slate-50 p-4">

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Batismo
                </p>

                <p class="mt-2 text-sm font-semibold text-slate-900">

                    @if ($membro->data_batismo)

                    Batizado

                    @else

                    Não informado

                    @endif

                </p>

            </div>

        </div>

    </div>

</div>

    {{-- =========================================================
        OBSERVAÇÕES
    ========================================================== --}}
    @if ($membro->observacoes)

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

            <p class="whitespace-pre-line text-sm leading-6 text-slate-700">{{ $membro->observacoes }}</p>

        </div>

    </div>

    @endif


    {{-- =========================================================
            MINISTÉRIOS
        ========================================================== --}}
    <div class="dashboard-card mt-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h3 class="text-lg font-semibold text-slate-900">
                    Ministérios
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Ministérios e departamentos nos quais o membro participa.
                </p>

            </div>

        </div>


        <div
            class="mt-6 rounded-xl border-2 border-dashed
                    border-slate-200 px-6 py-10 text-center">

            <div
                class="mx-auto flex h-12 w-12 items-center
                        justify-center rounded-full bg-slate-100">

                <svg
                    class="h-6 w-6 text-slate-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 3v18m-7-9h14" />

                </svg>

            </div>

            <h4 class="mt-4 font-semibold text-slate-700">
                Nenhum ministério vinculado
            </h4>

            <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                Quando implementarmos o módulo de Ministérios,
                os vínculos deste membro aparecerão aqui.
            </p>

        </div>

    </div>


    {{-- =========================================================
            HISTÓRICO
        ========================================================== --}}
    <div class="dashboard-card mt-6">

        <div>

            <h3 class="text-lg font-semibold text-slate-900">
                Histórico do membro
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Alterações e acontecimentos relacionados ao cadastro.
            </p>

        </div>


        <div class="mt-6">

            <div class="relative border-l-2 border-slate-200 pl-6">

                <div class="relative pb-6">

                    <span
                        class="absolute -left-[31px] top-1
                                h-3 w-3 rounded-full
                                bg-slate-900 ring-4 ring-white">
                    </span>

                    <p class="text-sm font-semibold text-slate-800">
                        Membro cadastrado no sistema
                    </p>

                    <p class="mt-1 text-xs text-slate-400">

                        @if ($membro->data_cadastro)

                        {{ $membro->data_cadastro->format('d/m/Y H:i') }}

                        @else

                        Data não disponível

                        @endif

                    </p>

                </div>


                @if ($membro->data_batismo)

                <div class="relative pb-2">

                    <span
                        class="absolute -left-[31px] top-1
                                    h-3 w-3 rounded-full
                                    bg-cyan-500 ring-4 ring-white">
                    </span>

                    <p class="text-sm font-semibold text-slate-800">
                        Batismo registrado
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        {{ $membro->data_batismo->format('d/m/Y') }}
                    </p>

                </div>

                @endif

            </div>

        </div>

</div>

@endsection