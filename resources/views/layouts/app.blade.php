<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Vendas Internas' }} — Rogga</title>

    {{-- Aplica dark mode antes do CSS para evitar flash --}}
    <script>
        (function () {
            var stored = localStorage.getItem('theme');
            var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 dark:bg-gray-950 min-h-screen flex flex-col transition-colors">

    <header class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="{{ route('catalog') }}" class="flex items-center gap-2">
                    <span class="text-xl font-bold text-red-700 dark:text-red-500 tracking-tight">Vendas Internas</span>
                    <span class="hidden sm:inline text-gray-400 dark:text-gray-500 text-sm font-normal">— Rogga</span>
                </a>

                {{-- Nav + ações --}}
                <div class="flex items-center gap-1">
                    <a href="{{ route('catalog') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition-colors
                              {{ request()->routeIs('catalog') || request()->routeIs('equipment.show')
                                 ? 'bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400'
                                 : 'text-gray-600 dark:text-gray-300 hover:text-red-700 dark:hover:text-red-400 hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        Catálogo
                    </a>

                    @if (session('admin_authenticated'))
                        <a href="{{ route('admin.equipment') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium transition-colors
                                  {{ request()->routeIs('admin.*')
                                     ? 'bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400'
                                     : 'text-gray-600 dark:text-gray-300 hover:text-red-700 dark:hover:text-red-400 hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                            Administração
                        </a>
                        <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-2 rounded-md text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-red-700 dark:hover:text-red-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                Sair
                            </button>
                        </form>
                    @else
                        <a href="{{ route('admin.login') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium transition-colors
                                  {{ request()->routeIs('admin.*')
                                     ? 'bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400'
                                     : 'text-gray-600 dark:text-gray-300 hover:text-red-700 dark:hover:text-red-400 hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                            Administração
                        </a>
                    @endif

                    {{-- Toggle dark mode --}}
                    <button onclick="toggleDark()"
                            id="btn-dark-toggle"
                            class="ml-2 p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                            title="Alternar modo escuro">
                        {{-- Ícone sol (modo claro) --}}
                        <svg id="icon-sun" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                        </svg>
                        {{-- Ícone lua (modo escuro) --}}
                        <svg id="icon-moon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg text-green-800 dark:text-green-400 text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 flex items-center gap-3 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg text-red-800 dark:text-red-400 text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-5a1 1 0 112 0v-4a1 1 0 10-2 0v4zm1-8a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 text-center text-gray-400 dark:text-gray-600 text-sm">
            Vendas Internas &copy; {{ date('Y') }} — Rogga
        </div>
    </footer>

    @livewireScripts

    <script>
        // Inicializa ícones conforme o estado atual
        (function () {
            var isDark = document.documentElement.classList.contains('dark');
            document.getElementById('icon-sun').classList.toggle('hidden', isDark);
            document.getElementById('icon-moon').classList.toggle('hidden', !isDark);
        })();

        function toggleDark() {
            var html = document.documentElement;
            var isDark = html.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            document.getElementById('icon-sun').classList.toggle('hidden', isDark);
            document.getElementById('icon-moon').classList.toggle('hidden', !isDark);
        }
    </script>
</body>
</html>
