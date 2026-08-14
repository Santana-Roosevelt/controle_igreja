@extends('layouts.app')
@section('title', 'Editar Membro')
@section('header-subtitle', 'Atualize as informações do membro')
@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="mb-6 flex min-w-0 items-center gap-3 sm:gap-4">
            <a
                href="{{ route('membros.index') }}"
                title="Voltar para membros"
                aria-label="Voltar para membros"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-50 hover:text-slate-900"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>

            <div class="min-w-0">
                <h1 class="text-xl font-bold text-slate-900 sm:text-2xl">Editar Membro</h1>
                <p class="mt-1 text-sm text-slate-500">Atualize as informações do membro.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('membros.update', $membro) }}" class="dashboard-card sm:p-8">
            @csrf
            @method('PUT')

            @include('membros._form')

            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ route('membros.index') }}" class="w-full rounded-lg border border-slate-200 px-5 py-2.5 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50 sm:w-auto">
                    Cancelar
                </a>
                <button type="submit" class="w-full rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 sm:w-auto">
                    Salvar Alterações
                </button>
            </div>
        </form>
    </div>
@endsection
@if (false)
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Membro | Sistema de Gestão para Igreja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

    <main class="min-h-screen p-4 sm:p-6 lg:p-8">

        <div class="mx-auto max-w-4xl">

            <div class="mb-6">

                <a
                    href="{{ route('membros.index') }}"
                    class="text-sm font-medium text-slate-500
                           hover:text-slate-900">

                    ← Voltar para membros
                </a>

                <h1
                    class="mt-3 text-2xl font-bold
                           text-slate-900">

                    Editar Membro
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Atualize as informações do membro.
                </p>

            </div>


            <form
                method="POST"
                action="{{ route('membros.update', $membro) }}"
                class="rounded-xl border border-slate-200
                       bg-white p-6 shadow-sm sm:p-8">

                @csrf
                @method('PUT')

                @include('membros._form')


                <div
                    class="mt-8 flex items-center
                           justify-end gap-3
                           border-t border-slate-100 pt-6">

                    <a
                        href="{{ route('membros.index') }}"
                        class="rounded-lg border border-slate-200
                               px-5 py-2.5 text-sm
                               font-semibold text-slate-600
                               hover:bg-slate-50">

                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-slate-900
                               px-5 py-2.5 text-sm
                               font-semibold text-white
                               hover:bg-slate-800">

                        Salvar Alterações
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>

</html>
@endif
