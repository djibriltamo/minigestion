@extends('layouts.app')
@section('title', 'Modifier la tâche')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Modifier la tâche</h1>

<div class="rounded-xl bg-white p-6 shadow">
    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @method('PUT')
        @include('tasks.form', ['submit' => 'Mettre à jour'])
    </form>
</div>
@endsection
