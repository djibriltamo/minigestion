@extends('layouts.app')
@section('title', 'Modifier le produit')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Modifier le produit</h1>

<div class="rounded-xl bg-white p-6 shadow">
    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data"
          onsubmit="const b = this.querySelector('[type=submit]'); b.disabled = true; b.textContent = 'Enregistrement…'">
        @method('PUT')
        @include('products.form', ['submit' => 'Mettre à jour'])
    </form>
</div>
@endsection
