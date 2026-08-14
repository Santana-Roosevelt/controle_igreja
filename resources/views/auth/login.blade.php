<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Sistema de Gestão para Igreja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-100 px-3 py-4 sm:px-4">

    <div class="w-full max-w-md">

        <!-- Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">

            <!-- Cabeçalho -->
            <div class="px-5 pb-6 pt-6 text-center sm:px-8 sm:pt-8">

                <!-- Logo -->
                <div class="flex justify-center mb-5">
                    <div
                        class="w-20 h-20 rounded-full bg-slate-900 flex items-center justify-center shadow-md border-4 border-yellow-500">

                        <!--
                            Substitua este conteúdo pela logo oficial posteriormente.
                            Exemplo:
                            <img src="{{ asset('images/logo.png') }}" ...>
                        -->

                        <span class="text-yellow-400 font-bold text-2xl">
                            AD
                        </span>
                    </div>
                </div>

                <h1 class="text-2xl font-bold text-slate-900">
                    Sistema de Gestão
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Assembleia de Deus - Pituba
                </p>

                <div class="w-12 h-1 bg-yellow-500 mx-auto mt-4 rounded-full"></div>

                <p class="text-sm text-slate-500 mt-5">
                    Acesse sua conta para continuar
                </p>
            </div>


            <!-- Formulário -->
            <div class="px-5 pb-6 sm:px-8 sm:pb-8">

                <!-- Mensagem de erro geral -->
                @if ($errors->any())
                    <div
                        class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                        <div class="flex items-start gap-3">

                            <svg
                                class="w-5 h-5 mt-0.5 flex-shrink-0"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />

                            </svg>

                            <div>
                                <p class="font-medium">
                                    Não foi possível realizar o login.
                                </p>

                                <p class="mt-1">
                                    {{ $errors->first() }}
                                </p>
                            </div>

                        </div>
                    </div>
                @endif


                <form method="POST" action="{{ route('login') }}" class="space-y-5">

                    @csrf


                    <!-- E-mail -->
                    <div>

                        <label
                            for="email"
                            class="block text-sm font-medium text-slate-700 mb-2">

                            E-mail
                        </label>

                        <div class="relative">

                            <!-- Ícone -->
                            <div
                                class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">

                                <svg
                                    class="w-5 h-5 text-slate-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-3.51 7.15" />

                                </svg>

                            </div>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                required
                                autofocus
                                placeholder="seu@email.com"
                                class="w-full pl-10 pr-4 py-3 border border-slate-300 rounded-lg
                                       text-slate-900 placeholder-slate-400
                                       focus:outline-none focus:ring-2 focus:ring-yellow-500
                                       focus:border-yellow-500 transition
                                       @error('email') border-red-400 @enderror">

                        </div>

                        @error('email')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <!-- Senha -->
                    <div>

                        <div class="flex items-center justify-between mb-2">

                            <label
                                for="password"
                                class="block text-sm font-medium text-slate-700">

                                Senha
                            </label>

                        </div>

                        <div class="relative">

                            <!-- Ícone de cadeado -->
                            <div
                                class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">

                                <svg
                                    class="w-5 h-5 text-slate-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 10-8 0v2h8z" />

                                </svg>

                            </div>


                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                required
                                placeholder="Digite sua senha"
                                class="w-full pl-10 pr-12 py-3 border border-slate-300 rounded-lg
                                       text-slate-900 placeholder-slate-400
                                       focus:outline-none focus:ring-2 focus:ring-yellow-500
                                       focus:border-yellow-500 transition">

                            <!-- Botão mostrar senha -->
                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 px-3 flex items-center
                                       text-slate-400 hover:text-slate-700 transition"
                                aria-label="Mostrar senha">

                                <svg
                                    id="eyeIcon"
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />

                                </svg>

                            </button>

                        </div>

                        @error('password')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <!-- Lembrar-me + Esqueci senha -->
                    <div class="flex items-center justify-between">

                        <label class="flex items-center gap-2 cursor-pointer">

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="w-4 h-4 rounded border-slate-300
                                       text-slate-900 focus:ring-yellow-500">

                            <span class="text-sm text-slate-600">
                                Lembrar-me
                            </span>

                        </label>


                        <a
                            href="{{ route('password.request') }}"
                            class="text-sm font-medium text-slate-700
                                   hover:text-yellow-600 transition">

                            Esqueci minha senha
                        </a>

                    </div>


                    <!-- Botão -->
                    <button
                        type="submit"
                        class="w-full py-3 px-4 rounded-lg
                               bg-slate-900 text-white font-semibold
                               border-b-4 border-yellow-500
                               hover:bg-slate-800
                               active:border-b-2
                               transition duration-200
                               focus:outline-none focus:ring-2
                               focus:ring-yellow-500 focus:ring-offset-2">

                        Entrar
                    </button>

                </form>

            </div>

        </div>


        <!-- Rodapé -->
        <p class="text-center text-xs text-slate-400 mt-6">
            Sistema de Gestão para Igreja
        </p>

    </div>


    <!-- Mostrar / esconder senha -->
    <script>

        function togglePassword() {

            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === 'password') {

                password.type = 'text';

                eyeIcon.innerHTML = `
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.165-3.574M6.6 6.6A9.95 9.95 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.97 9.97 0 01-3.045 4.567M6.6 6.6L3 3m3.6 3.6l4.8 4.8m0 0a3 3 0 104.243 4.243M11.4 11.4l4.243 4.243"
                    />
                `;

            } else {

                password.type = 'password';

                eyeIcon.innerHTML = `
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                    />
                `;
            }
        }

    </script>

</body>

</html>
