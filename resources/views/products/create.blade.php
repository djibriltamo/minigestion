@extends('layouts.app')
@section('title', 'Nouveau produit')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Nouveau produit</h1>

<div class="rounded-xl bg-white p-6 shadow">
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data"
          onsubmit="const b = this.querySelector('[type=submit]'); b.disabled = true; b.textContent = 'Enregistrement…'">
        @include('products.form', ['submit' => 'Enregistrer'])
    </form>
</div>
@endsection
