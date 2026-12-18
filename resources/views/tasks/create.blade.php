@extends('layouts.app')
@section('title', 'Nouvelle tâche')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Nouvelle tâche</h1>

<div class="rounded-xl bg-white p-6 shadow">
    <form method="POST" action="{{ route('tasks.store') }}">
        @include('tasks.form', ['submit' => 'Enregistrer'])
    </form>
</div>
@endsection
