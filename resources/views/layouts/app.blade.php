<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Accueil') - MiniGestion</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    {{-- Appliqué avant l'affichage pour éviter un flash clair. Défaut : sombre. --}}
    <script>
        try {
            document.documentElement.classList.toggle('dark', (localStorage.getItem('theme') ?? 'dark') === 'dark');
        } catch (e) {
            document.documentElement.classList.add('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-4 px-4">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex h-16 items-center gap-2 text-lg font-bold text-indigo-600">
                <x-logo class="h-8 w-8" />
                <span>MiniGestion</span>
            </a>

            {{-- Boutons toujours visibles : thème, notifications, menu burger (mobile) --}}
            <div class="flex h-16 items-center gap-1 lg:order-3">
                <button type="button" id="theme-toggle" title="Changer de thème" aria-label="Changer de thème"
                        class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-indigo-600">
                    <svg class="hidden h-5 w-5 dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
                    </svg>
                    <svg class="h-5 w-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/>
                    </svg>
                </button>

                @auth
                    <a href="{{ route('notifications.index') }}" class="relative rounded-lg p-2 hover:bg-slate-100" aria-label="Notifications">
                        🔔
                        @if ($unread = auth()->user()->unreadNotifications()->count())
                            <span class="absolute right-0 top-0 rounded-full bg-red-600 px-1.5 text-[10px] font-bold text-white">{{ $unread }}</span>
                        @endif
                    </a>
                @endauth

                <button type="button" id="menu-toggle" aria-label="Menu" aria-expanded="false" aria-controls="menu"
                        class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                </button>
            </div>

            {{-- Menu : replié sur mobile, en ligne à partir de 1024 px --}}
            <div id="menu" class="hidden w-full flex-col gap-1 pb-4 lg:order-2 lg:flex lg:w-auto lg:flex-1 lg:flex-row lg:items-center lg:pb-0">
                <a href="{{ route('products.index') }}" class="nav-link">{{ __('Produits') }}</a>

                @auth
                    <a href="{{ route('tasks.index') }}" class="nav-link">{{ __('Tâches') }}</a>

                    @can('viewAny', \App\Models\Order::class)
                        <a href="{{ route('orders.index') }}" class="nav-link">{{ __('Commandes') }}</a>
                    @endcan

                    @can('manage-content')
                        <a href="{{ route('employees.index') }}" class="nav-link">{{ __('Employés') }}</a>
                        <a href="{{ route('payments.index') }}" class="nav-link">{{ __('Paiements') }}</a>
                    @endcan

                    @can('viewAny', \App\Models\User::class)
                        <a href="{{ route('users.index') }}" class="nav-link">{{ __('Utilisateurs') }}</a>
                    @endcan
                @endauth

                {{-- Zone de droite : langue, compte --}}
                <div class="mt-2 flex flex-wrap items-center gap-3 border-t border-slate-200 px-3 pt-3 lg:ml-auto lg:mt-0 lg:border-0 lg:px-0 lg:pt-0">
                    <span class="flex gap-1 text-xs">
                        <a href="{{ route('locale', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'font-bold text-indigo-600' : 'text-slate-400' }}">FR</a>
                        <span class="text-slate-300">|</span>
                        <a href="{{ route('locale', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'font-bold text-indigo-600' : 'text-slate-400' }}">EN</a>
                    </span>

                    @auth
                        <span class="hidden text-sm text-slate-500 xl:inline">{{ auth()->user()->name }}</span>
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ auth()->user()->role->badgeClasses() }}">
                            {{ auth()->user()->role->label() }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-secondary !px-3 !py-1.5">{{ __('Déconnexion') }}</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">{{ __('Connexion') }}</a>
                        <a href="{{ route('register') }}" class="btn-primary !px-3 !py-1.5">{{ __('Inscription') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-4 py-6 sm:py-8">
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    @auth
        @include('partials.assistant')
    @endauth

    <script>
        // Thème clair / sombre
        document.getElementById('theme-toggle').addEventListener('click', () => {
            const dark = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
        });

        // Menu burger (mobile)
        const menuToggle = document.getElementById('menu-toggle');
        const menu = document.getElementById('menu');
        menuToggle.addEventListener('click', () => {
            const open = menu.classList.toggle('hidden') === false;
            menu.classList.toggle('flex', open);
            menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    </script>
    @stack('scripts')
</body>
</html>
