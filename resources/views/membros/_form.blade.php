{{-- ============================================================
    DADOS PESSOAIS
============================================================ --}}
<div>

    <div class="mb-5">
        <h2 class="text-lg font-semibold text-slate-900">
            Dados pessoais
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Informações pessoais do membro.
        </p>
    </div>


    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        {{-- Nome --}}
        <div class="md:col-span-2">

            <label
                for="nome_completo"
                class="mb-2 block text-sm font-medium text-slate-700">

                Nome completo
            </label>

            <input
                id="nome_completo"
                name="nome_completo"
                type="text"
                value="{{ old('nome_completo', $membro->nome_completo ?? '') }}"
                required
                class="w-full rounded-lg border border-slate-300
                       px-4 py-3 text-slate-900
                       focus:border-yellow-500
                       focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">

            @error('nome_completo')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Data de nascimento --}}
        <div>

            <label
                for="data_nascimento"
                class="mb-2 block text-sm font-medium text-slate-700">

                Data de nascimento
            </label>

            <input
                id="data_nascimento"
                name="data_nascimento"
                type="date"
                value="{{ old(
                    'data_nascimento',
                    isset($membro) && $membro->data_nascimento
                        ? $membro->data_nascimento->format('Y-m-d')
                        : ''
                ) }}"
                required
                class="w-full rounded-lg border border-slate-300 px-4 py-3
                       focus:border-yellow-500 focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">

            @error('data_nascimento')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Sexo --}}
        <div>

            <label
                for="sexo"
                class="mb-2 block text-sm font-medium text-slate-700">

                Sexo
            </label>

            <select
                id="sexo"
                name="sexo"
                class="w-full rounded-lg border border-slate-300 px-4 py-3
                       focus:border-yellow-500 focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">

                <option value="">Selecione</option>

                <option
                    value="masculino"
                    @selected(old('sexo', $membro->sexo ?? '') === 'masculino')>
                    Masculino
                </option>

                <option
                    value="feminino"
                    @selected(old('sexo', $membro->sexo ?? '') === 'feminino')>
                    Feminino
                </option>

            </select>

            @error('sexo')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Estado civil --}}
        <div>

            <label
                for="estado_civil"
                class="mb-2 block text-sm font-medium text-slate-700">

                Estado civil
            </label>

            <select
                id="estado_civil"
                name="estado_civil"
                class="w-full rounded-lg border border-slate-300 px-4 py-3
                       focus:border-yellow-500 focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">

                <option value="">Selecione</option>

                <option
                    value="solteiro"
                    @selected(old('estado_civil', $membro->estado_civil ?? '') === 'solteiro')>
                    Solteiro(a)
                </option>

                <option
                    value="casado"
                    @selected(old('estado_civil', $membro->estado_civil ?? '') === 'casado')>
                    Casado(a)
                </option>

                <option
                    value="viuvo"
                    @selected(old('estado_civil', $membro->estado_civil ?? '') === 'viuvo')>
                    Viúvo(a)
                </option>

                <option
                    value="divorciado"
                    @selected(old('estado_civil', $membro->estado_civil ?? '') === 'divorciado')>
                    Divorciado(a)
                </option>

            </select>

            @error('estado_civil')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

        </div>

    </div>

</div>


{{-- ============================================================
    CONTATO
============================================================ --}}
<div class="mt-8 border-t border-slate-200 pt-8">

    <div class="mb-5">

        <h2 class="text-lg font-semibold text-slate-900">
            Contato
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Informações para contato e localização.
        </p>

    </div>


    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        {{-- E-mail --}}
        <div>

            <label
                for="email"
                class="mb-2 block text-sm font-medium text-slate-700">

                E-mail
            </label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $membro->email ?? '') }}"
                required
                class="w-full rounded-lg border border-slate-300 px-4 py-3
                       focus:border-yellow-500 focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">

            @error('email')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Telefone --}}
        <div>

            <label
                for="telefone"
                class="mb-2 block text-sm font-medium text-slate-700">

                Telefone
            </label>

            <input
                id="telefone"
                name="telefone"
                type="text"
                value="{{ old('telefone', $membro->telefone ?? '') }}"
                required
                placeholder="(71) 99999-9999"
                class="w-full rounded-lg border border-slate-300 px-4 py-3
                       focus:border-yellow-500 focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">

            @error('telefone')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Bairro --}}
        <div class="md:col-span-2">

            <label
                for="bairro"
                class="mb-2 block text-sm font-medium text-slate-700">

                Bairro
            </label>

            <input
                id="bairro"
                name="bairro"
                type="text"
                value="{{ old('bairro', $membro->bairro ?? '') }}"
                placeholder="Informe o bairro"
                class="w-full rounded-lg border border-slate-300 px-4 py-3
                       focus:border-yellow-500 focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">

            @error('bairro')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

        </div>

    </div>

</div>


{{-- ============================================================
    VIDA ECLESIÁSTICA
============================================================ --}}
<div class="mt-8 border-t border-slate-200 pt-8">

    <div class="mb-5">

        <h2 class="text-lg font-semibold text-slate-900">
            Vida eclesiástica
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Informações relacionadas à trajetória do membro na igreja.
        </p>

    </div>


    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        {{-- Conversão --}}
        <div>

            <label
                for="data_conversao"
                class="mb-2 block text-sm font-medium text-slate-700">

                Data de conversão
            </label>

            <input
                id="data_conversao"
                name="data_conversao"
                type="date"
                value="{{ old(
                    'data_conversao',
                    isset($membro) && $membro->data_conversao
                        ? $membro->data_conversao->format('Y-m-d')
                        : ''
                ) }}"
                class="w-full rounded-lg border border-slate-300 px-4 py-3
                       focus:border-yellow-500 focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">

            @error('data_conversao')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Batismo --}}
        <div>

            <label
                for="data_batismo"
                class="mb-2 block text-sm font-medium text-slate-700">

                Data de batismo
            </label>

            <input
                id="data_batismo"
                name="data_batismo"
                type="date"
                value="{{ old(
                    'data_batismo',
                    isset($membro) && $membro->data_batismo
                        ? $membro->data_batismo->format('Y-m-d')
                        : ''
                ) }}"
                class="w-full rounded-lg border border-slate-300 px-4 py-3
                       focus:border-yellow-500 focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">

            @error('data_batismo')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Cargo --}}
        <div>

            <label
                for="cargo_eclesiastico"
                class="mb-2 block text-sm font-medium text-slate-700">

                Cargo eclesiástico
            </label>

            <select
                id="cargo_eclesiastico"
                name="cargo_eclesiastico"
                class="w-full rounded-lg border border-slate-300 px-4 py-3
                       focus:border-yellow-500 focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">

                <option value="">Selecione</option>

                @foreach ([
                    'Membro',
                    'Auxiliar',
                    'Diácono',
                    'Presbítero',
                    'Evangelista',
                    'Pastor'
                ] as $cargo)

                    <option
                        value="{{ $cargo }}"
                        @selected(
                            old(
                                'cargo_eclesiastico',
                                $membro->cargo_eclesiastico ?? ''
                            ) === $cargo
                        )>

                        {{ $cargo }}

                    </option>

                @endforeach

            </select>

            @error('cargo_eclesiastico')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Status --}}
        <div>

            <label
                for="status"
                class="mb-2 block text-sm font-medium text-slate-700">

                Status
            </label>

            <select
                id="status"
                name="status"
                required
                class="w-full rounded-lg border border-slate-300 px-4 py-3
                       focus:border-yellow-500 focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">

                <option
                    value="ativo"
                    @selected(old('status', $membro->status ?? 'ativo') === 'ativo')>

                    Ativo
                </option>

                <option
                    value="inativo"
                    @selected(old('status', $membro->status ?? '') === 'inativo')>

                    Inativo
                </option>

                <option
                    value="transferido"
                    @selected(old('status', $membro->status ?? '') === 'transferido')>

                    Transferido
                </option>

            </select>

            @error('status')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Observações --}}
        <div class="md:col-span-2">

            <label
                for="observacoes"
                class="mb-2 block text-sm font-medium text-slate-700">

                Observações
            </label>

            <textarea
                id="observacoes"
                name="observacoes"
                rows="4"
                placeholder="Informações adicionais sobre o membro..."
                class="w-full resize-y rounded-lg border border-slate-300
                       px-4 py-3
                       focus:border-yellow-500
                       focus:outline-none
                       focus:ring-2 focus:ring-yellow-500/20">{{ old('observacoes', $membro->observacoes ?? '') }}</textarea>

            @error('observacoes')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

        </div>

    </div>

</div>