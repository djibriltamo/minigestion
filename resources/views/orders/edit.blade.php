@extends('layouts.app')
@section('title', 'Modifier la commande')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Modifier la commande {{ $order->reference }}</h1>

<div class="rounded-xl bg-white p-6 shadow">
    <form method="POST" action="{{ route('orders.update', $order) }}"
          onsubmit="const b = this.querySelector('[type=submit]'); b.disabled = true; b.textContent = 'Envoi…'">
        @method('PUT')
        @include('orders.form', ['submit' => 'Mettre à jour'])
    </form>
</div>
@endsection
