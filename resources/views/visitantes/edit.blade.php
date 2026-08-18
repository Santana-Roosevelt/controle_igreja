@extends('layouts.app')

@section('title', 'Editar Visitante')

@section('content')

    <div class="mx-auto max-w-4xl">

        <div class="mb-6">

            <a
                href="{{ route('visitantes.index') }}"
                class="text-sm font-medium text-slate-500 hover:text-slate-900">

                ← Voltar para visitantes
            </a>

            <h1 class="mt-3 text-2xl font-bold text-slate-900">
                Editar Visitante
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Atualize os dados e o andamento do acompanhamento.
            </p>

        </div>


        <form
            method="POST"
            action="{{ route('visitantes.update', $visitante) }}"
            class="rounded-xl border border-slate-200
                   bg-white p-6 shadow-sm sm:p-8">

            @csrf
            @method('PUT')

            @include('visitantes._form')


            <div
                class="mt-8 flex justify-end gap-3
                       border-t border-slate-200 pt-6">

                <a
                    href="{{ route('visitantes.index') }}"
                    class="rounded-lg border border-slate-300
                           px-5 py-2.5 text-sm font-semibold
                           text-slate-600 hover:bg-slate-50">

                    Cancelar
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-slate-900
                           px-5 py-2.5 text-sm font-semibold
                           text-white hover:bg-slate-800">

                    Salvar Alterações
                </button>

            </div>

        </form>

    </div>

@endsection