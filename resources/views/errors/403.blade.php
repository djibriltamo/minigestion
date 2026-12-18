@extends('layouts.app')
@section('title', 'Accès refusé')

@section('content')
<div class="mx-auto max-w-md rounded-xl bg-white p-10 text-center shadow">
    <p class="text-5xl font-bold text-red-500">403</p>
    <h1 class="mt-4 text-xl font-semibold">Accès refusé</h1>
    <p class="mt-2 text-sm text-slate-500">Vous n'avez pas les droits nécessaires pour cette action.</p>
    <a href="{{ url('/') }}" class="btn-primary mt-6">Retour à l'accueil</a>
</div>
@endsection
