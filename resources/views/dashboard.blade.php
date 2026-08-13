<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Sistema de Gestão para Igreja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center px-4">

    <div class="w-full max-w-lg bg-white rounded-xl shadow-lg p-8 text-center">

        <h1 class="text-2xl font-bold text-slate-900">
            Login realizado com sucesso! 🎉
        </h1>

        <p class="mt-3 text-slate-600">
            Bem-vindo,
            <strong>{{ auth()->user()->name }}</strong>.
        </p>

        <p class="mt-2 text-sm text-slate-500">
            Esta é uma tela temporária para validar a autenticação.
        </p>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf

            <button
                type="submit"
                class="px-5 py-3 rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-800 transition"
            >
                Sair
            </button>
        </form>

    </div>

</body>
</html>