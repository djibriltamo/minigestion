@extends('layouts.app')
@section('title', 'Connexion')

@section('content')
<div class="mx-auto max-w-md rounded-xl bg-white p-8 shadow">
    <h1 class="mb-6 text-2xl font-bold">Connexion</h1>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="input" required autofocus>
            @error('email')<p class="error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="label">Mot de passe</label>
            <input id="password" name="password" type="password" class="input" required>
            @error('password')<p class="error">{{ $message }}</p>@enderror
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" class="rounded border-slate-300"> Se souvenir de moi
        </label>

        <button type="submit" class="btn-primary w-full justify-center">Se connecter</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Pas de compte ? <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">S'inscrire</a>
    </p>
</div>
@endsection
