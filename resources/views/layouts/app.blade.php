<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Sistema de Gestão para Igreja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden bg-slate-100 text-slate-800">
    <div class="min-h-screen">
        <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-slate-950/50 lg:hidden" onclick="closeSidebar()"></div>

        <aside id="sidebar" class="sidebar">
            <div class="flex h-20 items-center gap-3 border-b border-slate-800 px-6">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl border-2 border-yellow-500 bg-slate-900"><span class="font-bold text-yellow-400">AD</span></div>
                <div><h1 class="text-sm font-bold">Sistema de Gestão</h1><p class="text-xs text-slate-400">Assembleia de Deus - Pituba</p></div>
            </div>
            <nav class="flex-1 overflow-y-auto px-4 py-6">
                <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Principal</p>
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'sidebar-link-active' : 'sidebar-link' }}"><svg class="h-5 w-5 {{ request()->routeIs('dashboard') ? 'text-yellow-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h7V3H3v7zm11 11h7v-7h-7v7zM3 21h7v-7H3v7zm11-11h7V3h-7v7z" /></svg>Dashboard</a>
                    <a href="{{ route('membros.index') }}" class="{{ request()->routeIs('membros.*') ? 'sidebar-link-active' : 'sidebar-link' }}"><svg class="h-5 w-5 {{ request()->routeIs('membros.*') ? 'text-yellow-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-4a4 4 0 10-8 0 4 4 0 008 0zm6 0a3 3 0 10-6 0" /></svg>Membros</a>
                    <a href="{{ route('visitantes.index') }}" class="{{ request()->routeIs('visitantes.*') ? 'sidebar-link-active' : 'sidebar-link' }}"><svg class="h-5 w-5 {{ request()->routeIs('visitantes.*') ? 'text-yellow-400' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v6m3-3h-6M7 11a4 4 0 100-8 4 4 0 000 8zm0 2c-4 0-6 2-6 5v2h10" /></svg>Visitantes</a>
                    <a href="#" class="sidebar-link"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21C12 21 4 16.5 4 9.5A4.5 4.5 0 0112 6a4.5 4.5 0 018 3.5C20 16.5 12 21 12 21z" /></svg>Decisões por Cristo</a>
                    <a href="#" class="sidebar-link"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18m-7-9h14" /></svg>Ministérios</a>
                    <a href="#" class="sidebar-link"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" /></svg>Eventos</a>
                    <a href="#" class="sidebar-link"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-5m4 5V7m4 10v-8M5 21h14" /></svg>Relatórios</a>
                </div>
                <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Sistema</p>
                <a href="#" class="sidebar-link"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15.5A3.5 3.5 0 1012 8a3.5 3.5 0 000 7.5zM19.4 15a1.7 1.7 0 00.3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 00-1.9-.3 1.7 1.7 0 00-1 1.6V21h-4v-.1a1.7 1.7 0 00-1-1.6 1.7 1.7 0 00-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 00.3-1.9 1.7 1.7 0 00-1.6-1H3v-4h.1a1.7 1.7 0 001.6-1 1.7 1.7 0 00-.3-1.9l-.1-.1L7 4.2l.1.1A1.7 1.7 0 009 4.6a1.7 1.7 0 001-1.6V3h4v.1a1.7 1.7 0 001 1.6 1.7 1.7 0 001.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 00-.3 1.9 1.7 1.7 0 001.6 1h.1v4H21a1.7 1.7 0 00-1.6 1z" /></svg>Configurações</a>
            </nav>
            <div class="border-t border-slate-800 p-4">
                <div class="mb-4 flex items-center gap-3"><div class="flex h-10 w-10 items-center justify-center rounded-full bg-yellow-500 font-bold text-slate-950">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><div class="min-w-0 flex-1"><p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p><p class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</p></div></div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border border-slate-700 px-4 py-2.5 text-sm font-medium text-slate-300 transition hover:border-red-500 hover:bg-red-500/10 hover:text-red-400"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" /></svg>Sair</button></form>
            </div>
        </aside>
        <div class="min-w-0 lg:pl-72">
            <header class="dashboard-header">
                <div class="flex min-w-0 items-center gap-3 sm:gap-4"><button type="button" onclick="openSidebar()" class="shrink-0 rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Abrir menu"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg></button><div class="min-w-0"><h2 class="truncate text-lg font-bold text-slate-900 sm:text-2xl">@yield('title')</h2><p class="hidden truncate text-sm text-slate-500 sm:block">@yield('header-subtitle', 'Sistema de Gestão para Igreja')</p></div></div>
                <div class="hidden max-w-48 shrink-0 text-right sm:block"><p class="text-sm text-slate-500">Bem-vindo,</p><p class="truncate text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p></div>
            </header>
            <main class="min-w-0 overflow-x-hidden p-3 sm:p-6 lg:p-8">@yield('content')</main>
        </div>
    </div>
    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        function openSidebar() { sidebar.classList.remove('-translate-x-full'); sidebarOverlay.classList.remove('hidden'); }
        function closeSidebar() { sidebar.classList.add('-translate-x-full'); sidebarOverlay.classList.add('hidden'); }
    </script>
</body>
</html>
