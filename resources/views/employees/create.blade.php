@extends('layouts.app')
@section('title', 'Nouvel employé')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Nouvel employé</h1>

<div class="rounded-xl bg-white p-6 shadow">
    <form method="POST" enctype="multipart/form-data" action="{{ route('employees.store') }}">
        @include('employees.form', ['submit' => 'Enregistrer'])
    </form>
</div>
@endsection
