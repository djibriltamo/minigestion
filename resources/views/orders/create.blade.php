@extends('layouts.app')
@section('title', 'Nouvelle commande')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Passer une commande</h1>

<div class="rounded-xl bg-white p-6 shadow">
    <form method="POST" action="{{ route('orders.store') }}"
          onsubmit="const b = this.querySelector('[type=submit]'); b.disabled = true; b.textContent = 'Envoi…'">
        @include('orders.form', ['submit' => 'Confirmer la commande'])
    </form>
</div>
@endsection
