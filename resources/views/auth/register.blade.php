@extends('layouts.app')
@section('title', 'Inscription')

@section('content')
<div class="mx-auto max-w-md rounded-xl bg-white p-8 shadow">
    <h1 class="mb-6 text-2xl font-bold">Créer un compte</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="label">Nom</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" class="input" required autofocus>
            @error('name')<p class="error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="email" class="label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="input" required>
            @error('email')<p class="error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="label">Mot de passe (8 caractères min.)</label>
            <input id="password" name="password" type="password" class="input" required>
            @error('password')<p class="error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password_confirmation" class="label">Confirmer le mot de passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="input" required>
        </div>

        <button type="submit" class="btn-primary w-full justify-center">S'inscrire</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Déjà inscrit ? <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Se connecter</a>
    </p>
</div>
@endsection
