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

@auth
    @include('partials.assistant')
@endauth
<body class="min-h-screen bg-slate-100 text-slate-800">
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2 text-lg font-bold text-indigo-600">
                <x-logo class="h-8 w-8" />
                <span>MiniGestion</span>
            </a>

            <div class="flex items-center gap-4 text-sm">

                <button type="button" id="theme-toggle" title="Changer de thème" aria-label="Changer de thème"
                        class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-indigo-600">
                    {{-- Soleil : affiché en thème sombre --}}
                    <svg class="hidden h-5 w-5 dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
                    </svg>
                    {{-- Lune : affichée en thème clair --}}
                    <svg class="h-5 w-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/>
                    </svg>
                </button>

                <span class="flex gap-1 text-xs">
                    <a href="{{ route('locale', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'font-bold text-indigo-600' : 'text-slate-400' }}">FR</a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('locale', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'font-bold text-indigo-600' : 'text-slate-400' }}">EN</a>
                </span>
                <a href="{{ route('products.index') }}" class="hover:text-indigo-600">{{ __('Produits') }}</a>
                @auth
                    <a href="{{ route('tasks.index') }}" class="hover:text-indigo-600">{{ __('Tâches') }}</a>
                    @can('viewAny', \App\Models\Order::class)
                        <a href="{{ route('orders.index') }}" class="hover:text-indigo-600">{{ __('Commandes') }}</a>
                    @endcan

                    @can('manage-content')
                        <a href="{{ route('employees.index') }}" class="hover:text-indigo-600">{{ __('Employés') }}</a>
                        <a href="{{ route('payments.index') }}" class="hover:text-indigo-600">{{ __('Paiements') }}</a>
                    @endcan

                    @can('viewAny', \App\Models\User::class)
                        <a href="{{ route('users.index') }}" class="hover:text-indigo-600">{{ __('Utilisateurs') }}</a>
                    @endcan

                    <a href="{{ route('notifications.index') }}" class="relative hover:text-indigo-600" aria-label="Notifications">
                        🔔
                        @if ($unread = auth()->user()->unreadNotifications()->count())
                            <span class="absolute -right-2 -top-2 rounded-full bg-red-600 px-1.5 text-[10px] font-bold text-white">{{ $unread }}</span>
                        @endif
                    </a>
                    <span class="text-slate-500">{{ auth()->user()->name }}</span>
                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ auth()->user()->role->badgeClasses() }}">
                        {{ auth()->user()->role->label() }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn-secondary rounded-lg bg-slate-800 px-3 py-1.5 text-white hover:bg-slate-700">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-600">Connexion</a>
                    <a href="{{ route('register') }}" class="btn-primary">Inscription</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-4 py-8">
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

    <script>
        document.getElementById('theme-toggle').addEventListener('click', () => {
            const dark = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
        });
    </script>

    @stack('scripts')
</body>
</html>
