{{-- DADOS PESSOAIS --}}
<div>

    <div class="mb-5">

        <h2 class="text-lg font-semibold text-slate-900">
            Dados pessoais
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Informações cadastrais do visitante.
        </p>

    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        <div class="md:col-span-2">

            <label class="mb-2 block text-sm font-medium text-slate-700">
                Nome completo
            </label>

            <input
                name="nome_completo"
                type="text"
                required
                value="{{ old('nome_completo', $visitante->nome_completo ?? '') }}"
                class="w-full rounded-lg border border-slate-300 px-4 py-3
                       focus:border-yellow-500 focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">

            @error('nome_completo')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

        </div>


        <div>

            <label class="mb-2 block text-sm font-medium text-slate-700">
                Data de nascimento
            </label>

            <input
                name="data_nascimento"
                type="date"
                value="{{ old(
                    'data_nascimento',
                    isset($visitante) && $visitante->data_nascimento
                        ? $visitante->data_nascimento->format('Y-m-d')
                        : ''
                ) }}"
                class="w-full rounded-lg border border-slate-300 px-4 py-3">

        </div>


        <div>

            <label class="mb-2 block text-sm font-medium text-slate-700">
                Sexo
            </label>

            <select
                name="sexo"
                class="w-full rounded-lg border border-slate-300 px-4 py-3">

                <option value="">Selecione</option>

                <option
                    value="masculino"
                    @selected(old('sexo', $visitante->sexo ?? '') === 'masculino')>
                    Masculino
                </option>

                <option
                    value="feminino"
                    @selected(old('sexo', $visitante->sexo ?? '') === 'feminino')>
                    Feminino
                </option>

            </select>

        </div>


        <div>

            <label class="mb-2 block text-sm font-medium text-slate-700">
                Estado civil
            </label>

            <select
                name="estado_civil"
                class="w-full rounded-lg border border-slate-300 px-4 py-3">

                <option value="">Selecione</option>

                @foreach ([
                    'solteiro' => 'Solteiro(a)',
                    'casado' => 'Casado(a)',
                    'divorciado' => 'Divorciado(a)',
                    'viuvo' => 'Viúvo(a)'
                ] as $valor => $texto)

                    <option
                        value="{{ $valor }}"
                        @selected(
                            old(
                                'estado_civil',
                                $visitante->estado_civil ?? ''
                            ) === $valor
                        )>

                        {{ $texto }}

                    </option>

                @endforeach

            </select>

        </div>

    </div>

</div>


{{-- CONTATO --}}
<div class="mt-8 border-t border-slate-200 pt-8">

    <h2 class="text-lg font-semibold text-slate-900">
        Contato
    </h2>

    <p class="mt-1 text-sm text-slate-500">
        Dados para contato com o visitante.
    </p>


    <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

        <div>

            <label class="mb-2 block text-sm font-medium text-slate-700">
                Telefone
            </label>

            <input
                name="telefone"
                type="text"
                required
                value="{{ old('telefone', $visitante->telefone ?? '') }}"
                placeholder="(71) 99999-9999"
                class="w-full rounded-lg border border-slate-300 px-4 py-3">

            @error('telefone')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

        </div>


        <div>

            <label class="mb-2 block text-sm font-medium text-slate-700">
                E-mail
            </label>

            <input
                name="email"
                type="email"
                value="{{ old('email', $visitante->email ?? '') }}"
                class="w-full rounded-lg border border-slate-300 px-4 py-3">

            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

        </div>


        <div class="md:col-span-2">

            <label class="mb-2 block text-sm font-medium text-slate-700">
                Bairro
            </label>

            <input
                name="bairro"
                type="text"
                value="{{ old('bairro', $visitante->bairro ?? '') }}"
                class="w-full rounded-lg border border-slate-300 px-4 py-3">

        </div>

    </div>

</div>


{{-- VISITA E ACOMPANHAMENTO --}}
<div class="mt-8 border-t border-slate-200 pt-8">

    <h2 class="text-lg font-semibold text-slate-900">
        Visita e acompanhamento
    </h2>

    <p class="mt-1 text-sm text-slate-500">
        Informações relacionadas à visita e ao acompanhamento.
    </p>


    <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

        <div>

            <label class="mb-2 block text-sm font-medium text-slate-700">
                Data da visita
            </label>

            <input
                name="data_visita"
                type="date"
                required
                value="{{ old(
                    'data_visita',
                    isset($visitante) && $visitante->data_visita
                        ? $visitante->data_visita->format('Y-m-d')
                        : ''
                ) }}"
                class="w-full rounded-lg border border-slate-300 px-4 py-3">

        </div>


        <div>

            <label class="mb-2 block text-sm font-medium text-slate-700">
                Quem convidou
            </label>

            <input
                name="quem_convidou"
                type="text"
                value="{{ old('quem_convidou', $visitante->quem_convidou ?? '') }}"
                class="w-full rounded-lg border border-slate-300 px-4 py-3">

        </div>


        <div>

            <label class="mb-2 block text-sm font-medium text-slate-700">
                Status do acompanhamento
            </label>

            <select
                name="status_acompanhamento"
                required
                class="w-full rounded-lg border border-slate-300 px-4 py-3">

                <option
                    value="pendente"
                    @selected(
                        old(
                            'status_acompanhamento',
                            $visitante->status_acompanhamento ?? 'pendente'
                        ) === 'pendente'
                    )>
                    Pendente
                </option>

                <option
                    value="em_contato"
                    @selected(
                        old(
                            'status_acompanhamento',
                            $visitante->status_acompanhamento ?? ''
                        ) === 'em_contato'
                    )>
                    Em contato
                </option>

                <option
                    value="finalizado"
                    @selected(
                        old(
                            'status_acompanhamento',
                            $visitante->status_acompanhamento ?? ''
                        ) === 'finalizado'
                    )>
                    Finalizado
                </option>

            </select>

        </div>


        <div class="flex items-center">

            <label
                class="mt-7 flex cursor-pointer
                       items-center gap-3">

                <input
                    type="checkbox"
                    name="decisao_cristo"
                    value="1"
                    @checked(
                        old(
                            'decisao_cristo',
                            $visitante->decisao_cristo ?? false
                        )
                    )
                    class="h-4 w-4 rounded border-slate-300
                           text-slate-900 focus:ring-yellow-500">

                <span class="text-sm font-medium text-slate-700">
                    Houve decisão por Cristo
                </span>

            </label>

        </div>


        <div class="md:col-span-2">

            <label class="mb-2 block text-sm font-medium text-slate-700">
                Observações
            </label>

            <textarea
                name="observacoes"
                rows="4"
                class="w-full rounded-lg border border-slate-300
                       px-4 py-3">{{ old(
                    'observacoes',
                    $visitante->observacoes ?? ''
                ) }}</textarea>

        </div>

    </div>

</div>