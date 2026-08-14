@extends('layouts.app')

@section('title', 'Dashboard')
@section('header-subtitle', 'Visão geral da igreja')

@section('content')
    <div class="mb-6 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <div><h3 class="text-2xl font-bold text-slate-900">Visão Geral</h3><p class="mt-1 text-sm text-slate-500">Acompanhe os principais indicadores da igreja.</p></div>
        <div class="flex flex-wrap items-center gap-2 rounded-xl border border-slate-200 bg-white p-2 shadow-sm"><button type="button" class="period-button-active">Este Mês</button><button type="button" class="period-button">Este Ano</button><button type="button" class="period-button">Personalizado</button></div>
    </div>
    <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([['Total de Membros', number_format($totalMembros, 0, ',', '.'), 'bg-blue-50 text-blue-700', 'Total atual', 'registros cadastrados'], ['Novos Visitantes', '86', 'bg-amber-50 text-amber-700', '↑ 12%', 'neste período'], ['Decisões por Cristo', '32', 'bg-yellow-50 text-yellow-700', '↑ 18,5%', 'neste período'], ['Pessoas Batizadas', '18', 'bg-cyan-50 text-cyan-700', '↑ 12%', 'neste período']] as [$title, $total, $color, $growth, $comparison])
            <div class="dashboard-card"><div class="flex items-start justify-between"><div><p class="text-sm font-medium text-slate-500">{{ $title }}</p><p @if ($title === 'Total de Membros') data-testid="total-members" @endif class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $total }}</p></div><div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $color }}"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21C12 21 4 16.5 4 9.5A4.5 4.5 0 0112 6a4.5 4.5 0 018 3.5C20 16.5 12 21 12 21z" /></svg></div></div><div class="mt-5 flex items-center gap-2"><span class="stat-badge">{{ $growth }}</span><span class="text-xs text-slate-400">{{ $comparison }}</span></div></div>
        @endforeach
    </section>
    <section class="mt-6"><div class="alert-box"><div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between"><div><h4 class="font-semibold text-amber-950">Pendências que precisam de atenção</h4><p class="mt-1 text-sm text-amber-800">Existem registros que precisam de acompanhamento da secretaria.</p><div class="mt-4 flex flex-wrap gap-2"><span class="rounded-lg bg-white/70 px-3 py-2 text-sm font-medium text-amber-900">12 visitantes sem acompanhamento</span><span class="rounded-lg bg-white/70 px-3 py-2 text-sm font-medium text-amber-900">5 cadastros incompletos</span><span class="rounded-lg bg-white/70 px-3 py-2 text-sm font-medium text-amber-900">3 batismos pendentes</span></div></div><button type="button" class="whitespace-nowrap rounded-lg bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-amber-700">Ver pendências</button></div></div></section>
    <section class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3"><div class="dashboard-card xl:col-span-2"><h4 class="font-semibold text-slate-900">Evolução de Decisões por Cristo</h4><p class="mt-1 text-sm text-slate-500">Quantidade registrada nos últimos meses.</p><div class="mt-6 flex h-72 items-center justify-center rounded-xl border-2 border-dashed border-slate-200 bg-slate-50"><div class="text-center"><p class="text-sm font-medium text-slate-500">Área reservada para gráfico</p><p class="mt-1 text-xs text-slate-400">Posteriormente podemos utilizar Chart.js</p></div></div></div><div class="dashboard-card"><h4 class="font-semibold text-slate-900">Visão Rápida</h4><p class="mt-1 text-sm text-slate-500">Indicadores do período.</p><div class="mt-6 space-y-5">@foreach ([['Visitantes acompanhados', '74%', 'w-[74%]', 'bg-slate-900'], ['Cadastros completos', '92%', 'w-[92%]', 'bg-slate-900'], ['Conversões acompanhadas', '68%', 'w-[68%]', 'bg-yellow-500']] as [$label, $percent, $width, $color])<div><div class="mb-2 flex justify-between text-sm"><span class="text-slate-600">{{ $label }}</span><span class="font-semibold text-slate-900">{{ $percent }}</span></div><div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full {{ $width }} rounded-full {{ $color }}"></div></div></div>@endforeach</div></div></section>
@endsection

@if (false)
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Sistema de Gestão para Igreja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen">

        {{-- =========================================================
            OVERLAY MOBILE
        ========================================================== --}}
        <div
            id="sidebarOverlay"
            class="fixed inset-0 z-40 hidden bg-slate-950/50 lg:hidden"
            onclick="closeSidebar()">
        </div>


        {{-- =========================================================
            SIDEBAR
        ========================================================== --}}
        <aside
            id="sidebar"
            class="sidebar">

            {{-- LOGO --}}
            <div class="flex h-20 items-center gap-3 border-b border-slate-800 px-6">

                <div
                    class="flex h-11 w-11 items-center justify-center
                           rounded-xl border-2 border-yellow-500 bg-slate-900">

                    <span class="font-bold text-yellow-400">
                        AD
                    </span>

                </div>

                <div>
                    <h1 class="text-sm font-bold">
                        Sistema de Gestão
                    </h1>

                    <p class="text-xs text-slate-400">
                        Assembleia de Deus - Pituba
                    </p>
                </div>

            </div>


            {{-- MENU --}}
            <nav class="flex-1 overflow-y-auto px-4 py-6">

                <p
                    class="mb-3 px-3 text-xs font-semibold uppercase
                           tracking-wider text-slate-500">
                    Principal
                </p>

                <div class="space-y-1">

                    {{-- Dashboard --}}
                    <a
                        href="{{ route('dashboard') }}"
                        class="sidebar-link-active">

                        <svg
                            class="h-5 w-5 text-yellow-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 10h7V3H3v7zm11 11h7v-7h-7v7zM3 21h7v-7H3v7zm11-11h7V3h-7v7z" />

                        </svg>

                        Dashboard
                    </a>


                    {{-- Membros --}}
                    <a
                        href="{{ route('membros.index') }}"
                        class="sidebar-link">

                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-4a4 4 0 10-8 0 4 4 0 008 0zm6 0a3 3 0 10-6 0" />

                        </svg>

                        Membros
                    </a>


                    {{-- Visitantes --}}
                    <a
                        href="#"
                        class="sidebar-link">

                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M18 9v6m3-3h-6M7 11a4 4 0 100-8 4 4 0 000 8zm0 2c-4 0-6 2-6 5v2h10" />

                        </svg>

                        Visitantes
                    </a>


                    {{-- Decisões --}}
                    <a
                        href="#"
                        class="sidebar-link">

                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 21C12 21 4 16.5 4 9.5A4.5 4.5 0 0112 6a4.5 4.5 0 018 3.5C20 16.5 12 21 12 21z" />

                        </svg>

                        Decisões por Cristo
                    </a>


                    {{-- Ministérios --}}
                    <a
                        href="#"
                        class="sidebar-link">

                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 3v18m-7-9h14" />

                        </svg>

                        Ministérios
                    </a>


                    {{-- Eventos --}}
                    <a
                        href="#"
                        class="sidebar-link">

                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />

                        </svg>

                        Eventos
                    </a>


                    {{-- Relatórios --}}
                    <a
                        href="#"
                        class="sidebar-link">

                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 17v-5m4 5V7m4 10v-8M5 21h14" />

                        </svg>

                        Relatórios
                    </a>

                </div>


                <p
                    class="mb-3 mt-8 px-3 text-xs font-semibold uppercase
                           tracking-wider text-slate-500">
                    Sistema
                </p>

                <a
                    href="#"
                    class="sidebar-link">

                    <svg
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 15.5A3.5 3.5 0 1012 8a3.5 3.5 0 000 7.5zM19.4 15a1.7 1.7 0 00.3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 00-1.9-.3 1.7 1.7 0 00-1 1.6V21h-4v-.1a1.7 1.7 0 00-1-1.6 1.7 1.7 0 00-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 00.3-1.9 1.7 1.7 0 00-1.6-1H3v-4h.1a1.7 1.7 0 001.6-1 1.7 1.7 0 00-.3-1.9l-.1-.1L7 4.2l.1.1A1.7 1.7 0 009 4.6a1.7 1.7 0 001-1.6V3h4v.1a1.7 1.7 0 001 1.6 1.7 1.7 0 001.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 00-.3 1.9 1.7 1.7 0 001.6 1h.1v4H21a1.7 1.7 0 00-1.6 1z" />

                    </svg>

                    Configurações
                </a>

            </nav>


            {{-- USUÁRIO / LOGOUT --}}
            <div class="border-t border-slate-800 p-4">

                <div class="mb-4 flex items-center gap-3">

                    <div
                        class="flex h-10 w-10 items-center justify-center
                               rounded-full bg-yellow-500 font-bold text-slate-950">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>

                    <div class="min-w-0 flex-1">

                        <p class="truncate text-sm font-semibold">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="truncate text-xs text-slate-400">
                            {{ auth()->user()->email }}
                        </p>

                    </div>

                </div>


                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2
                               rounded-lg border border-slate-700 px-4 py-2.5
                               text-sm font-medium text-slate-300 transition
                               hover:border-red-500 hover:bg-red-500/10
                               hover:text-red-400">

                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />

                        </svg>

                        Sair
                    </button>
                </form>

            </div>

        </aside>


        {{-- =========================================================
            CONTEÚDO
        ========================================================== --}}
        <div class="lg:pl-72">

            {{-- HEADER --}}
            <header
                class="dashboard-header">

                <div class="flex items-center gap-4">

                    {{-- Mobile --}}
                    <button
                        type="button"
                        onclick="openSidebar()"
                        class="rounded-lg border border-slate-200 p-2
                               text-slate-600 hover:bg-slate-100 lg:hidden">

                        <svg
                            class="h-6 w-6"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />

                        </svg>

                    </button>

                    <div>

                        <h2 class="text-xl font-bold text-slate-900 sm:text-2xl">
                            Dashboard
                        </h2>

                        <p class="hidden text-sm text-slate-500 sm:block">
                            Visão geral da igreja
                        </p>

                    </div>

                </div>


                <div class="text-right">

                    <p class="text-sm text-slate-500">
                        Bem-vindo,
                    </p>

                    <p class="text-sm font-semibold text-slate-900">
                        {{ auth()->user()->name }}
                    </p>

                </div>

            </header>


            {{-- =====================================================
                MAIN
            ====================================================== --}}
            <main class="p-4 sm:p-6 lg:p-8">

                {{-- TÍTULO + FILTRO --}}
                <div
                    class="mb-6 flex flex-col gap-4
                           xl:flex-row xl:items-center xl:justify-between">

                    <div>

                        <h3 class="text-2xl font-bold text-slate-900">
                            Visão Geral
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Acompanhe os principais indicadores da igreja.
                        </p>

                    </div>


                    {{-- FILTROS --}}
                    <div
                        class="flex flex-wrap items-center gap-2 rounded-xl
                               border border-slate-200 bg-white p-2 shadow-sm">

                        <button
                            type="button"
                            class="period-button-active">
                            Este Mês
                        </button>

                        <button
                            type="button"
                            class="period-button">
                            Este Ano
                        </button>

                        <button
                            type="button"
                            class="period-button">
                            Personalizado
                        </button>

                    </div>

                </div>


                {{-- =================================================
                    INDICADORES
                ================================================== --}}
                <section
                    class="grid grid-cols-1 gap-5
                           sm:grid-cols-2 xl:grid-cols-4">

                    {{-- MEMBROS --}}
                    <div
                        class="dashboard-card">

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Total de Membros
                                </p>

                                <p
                                    class="mt-2 text-3xl font-bold
                                           tracking-tight text-slate-900">
                                    {{ number_format($totalMembros, 0, ',', '.') }}
                                </p>

                            </div>

                            <div
                                class="flex h-12 w-12 items-center justify-center
                                       rounded-xl bg-blue-50 text-blue-700">

                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-4a4 4 0 10-8 0 4 4 0 008 0z" />

                                </svg>

                            </div>

                        </div>

                        <div class="mt-5 flex items-center gap-2">

                            <span
                                class="stat-badge">
                                ↑ 3,2%
                            </span>

                            <span class="text-xs text-slate-400">
                                comparado ao período anterior
                            </span>

                        </div>

                    </div>


                    {{-- VISITANTES --}}
                    <div
                        class="dashboard-card">

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Novos Visitantes
                                </p>

                                <p
                                    class="mt-2 text-3xl font-bold
                                           tracking-tight text-slate-900">
                                    86
                                </p>

                            </div>

                            <div
                                class="flex h-12 w-12 items-center justify-center
                                       rounded-xl bg-amber-50 text-amber-700">

                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M18 9v6m3-3h-6M7 11a4 4 0 100-8 4 4 0 000 8zm0 2c-4 0-6 2-6 5v2h10" />

                                </svg>

                            </div>

                        </div>

                        <div class="mt-5 flex items-center gap-2">

                            <span
                                class="stat-badge">
                                ↑ 12%
                            </span>

                            <span class="text-xs text-slate-400">
                                neste período
                            </span>

                        </div>

                    </div>


                    {{-- DECISÕES --}}
                    <div
                        class="dashboard-card">

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Decisões por Cristo
                                </p>

                                <p
                                    class="mt-2 text-3xl font-bold
                                           tracking-tight text-slate-900">
                                    32
                                </p>

                            </div>

                            <div
                                class="flex h-12 w-12 items-center justify-center
                                       rounded-xl bg-yellow-50 text-yellow-700">

                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 21C12 21 4 16.5 4 9.5A4.5 4.5 0 0112 6a4.5 4.5 0 018 3.5C20 16.5 12 21 12 21z" />

                                </svg>

                            </div>

                        </div>

                        <div class="mt-5 flex items-center gap-2">

                            <span
                                class="stat-badge">
                                ↑ 18,5%
                            </span>

                            <span class="text-xs text-slate-400">
                                neste período
                            </span>

                        </div>

                    </div>


                    {{-- BATIZADOS --}}
                    <div
                        class="dashboard-card">

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-sm font-medium text-slate-500">
                                    Pessoas Batizadas
                                </p>

                                <p
                                    class="mt-2 text-3xl font-bold
                                           tracking-tight text-slate-900">
                                    18
                                </p>

                            </div>

                            <div
                                class="flex h-12 w-12 items-center justify-center
                                       rounded-xl bg-cyan-50 text-cyan-700">

                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 3v8m0 0a4 4 0 100 8 4 4 0 000-8zm-8 8c1.5 1.5 4 2 8 2s6.5-.5 8-2M4 21c1.5-1.5 4-2 8-2s6.5.5 8 2" />

                                </svg>

                            </div>

                        </div>

                        <div class="mt-5 flex items-center gap-2">

                            <span
                                class="stat-badge">
                                ↑ 12%
                            </span>

                            <span class="text-xs text-slate-400">
                                neste período
                            </span>

                        </div>

                    </div>

                </section>


                {{-- =================================================
                    ALERTAS
                ================================================== --}}
                <section class="mt-6">

                    <div
                        class="alert-box">

                        <div
                            class="flex flex-col gap-4
                                   md:flex-row md:items-start md:justify-between">

                            <div class="flex gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0
                                           items-center justify-center
                                           rounded-xl bg-amber-100
                                           text-amber-700">

                                    <svg
                                        class="h-6 w-6"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 9v4m0 4h.01M10.3 3.8L2.7 17a2 2 0 001.7 3h15.2a2 2 0 001.7-3L13.7 3.8a2 2 0 00-3.4 0z" />

                                    </svg>

                                </div>

                                <div>

                                    <h4 class="font-semibold text-amber-950">
                                        Pendências que precisam de atenção
                                    </h4>

                                    <p class="mt-1 text-sm text-amber-800">
                                        Existem registros que precisam de
                                        acompanhamento da secretaria.
                                    </p>


                                    <div
                                        class="mt-4 flex flex-col gap-2
                                               sm:flex-row sm:flex-wrap">

                                        <span
                                            class="rounded-lg bg-white/70
                                                   px-3 py-2 text-sm
                                                   font-medium text-amber-900">

                                            12 visitantes sem acompanhamento
                                        </span>

                                        <span
                                            class="rounded-lg bg-white/70
                                                   px-3 py-2 text-sm
                                                   font-medium text-amber-900">

                                            5 cadastros incompletos
                                        </span>

                                        <span
                                            class="rounded-lg bg-white/70
                                                   px-3 py-2 text-sm
                                                   font-medium text-amber-900">

                                            3 batismos pendentes
                                        </span>

                                    </div>

                                </div>

                            </div>


                            <button
                                type="button"
                                class="whitespace-nowrap rounded-lg
                                       bg-amber-600 px-4 py-2.5
                                       text-sm font-semibold text-white
                                       transition hover:bg-amber-700">

                                Ver pendências
                            </button>

                        </div>

                    </div>

                </section>


                {{-- =================================================
                    GRÁFICOS
                ================================================== --}}
                <section class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">

                    {{-- GRÁFICO PRINCIPAL --}}
                    <div
                        class="dashboard-card xl:col-span-2">

                        <div
                            class="flex flex-col gap-2 sm:flex-row
                                   sm:items-center sm:justify-between">

                            <div>

                                <h4 class="font-semibold text-slate-900">
                                    Evolução de Decisões por Cristo
                                </h4>

                                <p class="mt-1 text-sm text-slate-500">
                                    Quantidade registrada nos últimos meses.
                                </p>

                            </div>

                            <span class="text-xs text-slate-400">
                                Últimos 6 meses
                            </span>

                        </div>


                        {{-- Placeholder gráfico --}}
                        <div
                            class="mt-6 flex h-72 items-center justify-center
                                   rounded-xl border-2 border-dashed
                                   border-slate-200 bg-slate-50">

                            <div class="text-center">

                                <svg
                                    class="mx-auto h-10 w-10 text-slate-300"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 19V9m5 10V5m5 14v-7m5 7V3" />

                                </svg>

                                <p
                                    class="mt-3 text-sm font-medium
                                           text-slate-500">
                                    Área reservada para gráfico
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Posteriormente podemos utilizar Chart.js
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- VISÃO RÁPIDA --}}
                    <div
                        class="dashboard-card">

                        <h4 class="font-semibold text-slate-900">
                            Visão Rápida
                        </h4>

                        <p class="mt-1 text-sm text-slate-500">
                            Indicadores do período.
                        </p>


                        <div class="mt-6 space-y-5">

                            <div>

                                <div
                                    class="mb-2 flex items-center
                                           justify-between text-sm">

                                    <span class="text-slate-600">
                                        Visitantes acompanhados
                                    </span>

                                    <span class="font-semibold text-slate-900">
                                        74%
                                    </span>

                                </div>

                                <div
                                    class="h-2 overflow-hidden
                                           rounded-full bg-slate-100">

                                    <div
                                        class="h-full w-[74%]
                                               rounded-full bg-slate-900">
                                    </div>

                                </div>

                            </div>


                            <div>

                                <div
                                    class="mb-2 flex items-center
                                           justify-between text-sm">

                                    <span class="text-slate-600">
                                        Cadastros completos
                                    </span>

                                    <span class="font-semibold text-slate-900">
                                        92%
                                    </span>

                                </div>

                                <div
                                    class="h-2 overflow-hidden
                                           rounded-full bg-slate-100">

                                    <div
                                        class="h-full w-[92%]
                                               rounded-full bg-slate-900">
                                    </div>

                                </div>

                            </div>


                            <div>

                                <div
                                    class="mb-2 flex items-center
                                           justify-between text-sm">

                                    <span class="text-slate-600">
                                        Conversões acompanhadas
                                    </span>

                                    <span class="font-semibold text-slate-900">
                                        68%
                                    </span>

                                </div>

                                <div
                                    class="h-2 overflow-hidden
                                           rounded-full bg-slate-100">

                                    <div
                                        class="h-full w-[68%]
                                               rounded-full bg-yellow-500">
                                    </div>

                                </div>

                            </div>

                        </div>


                        <div
                            class="mt-8 rounded-xl bg-slate-50 p-4">

                            <p
                                class="text-xs font-semibold uppercase
                                       tracking-wide text-slate-400">
                                Destaque
                            </p>

                            <p
                                class="mt-2 text-3xl font-bold
                                       text-slate-900">
                                32
                            </p>

                            <p class="mt-1 text-sm text-slate-500">
                                decisões por Cristo neste período
                            </p>

                        </div>

                    </div>

                </section>

            </main>

        </div>

    </div>


    {{-- =============================================================
        JS SIDEBAR MOBILE
    ============================================================== --}}
    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('hidden');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
        }
    </script>

</body>

</html>
@endif
