<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Accueil') - MiniGestion</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
            <a href="{{ url('/') }}" class="text-lg font-bold text-indigo-600">MiniGestion</a>

            <div class="flex items-center gap-4 text-sm">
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
                        <button class="rounded-lg bg-slate-800 px-3 py-1.5 text-white hover:bg-slate-700">Déconnexion</button>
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
    @stack('scripts')
</body>
</html>
