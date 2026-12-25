@extends('layouts.app')
@section('title', 'Modifier l\'employé')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Modifier l'employé</h1>

<div class="rounded-xl bg-white p-6 shadow">
    <form method="POST" enctype="multipart/form-data" action="{{ route('employees.update', $employee) }}">
        @method('PUT')
        @include('employees.form', ['submit' => 'Mettre à jour'])
    </form>
</div>
@endsection
