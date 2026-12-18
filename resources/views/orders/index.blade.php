@extends('layouts.app')
@section('title', 'Commandes')

@section('content')
@php($isAdmin = auth()->user()->isAdmin())

<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold">{{ $isAdmin ? 'Toutes les commandes' : 'Mes commandes' }}</h1>
        <p class="text-sm text-slate-500">{{ $orders->total() }} commande(s)</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn-primary">Voir les produits</a>
</div>

<form method="GET" action="{{ route('orders.index') }}" class="mb-6 flex items-end gap-3 rounded-xl bg-white p-4 shadow">
    <div>
        <label for="status" class="label">Statut</label>
        <select id="status" name="status" class="input" onchange="this.form.submit()">
            <option value="">Tous</option>
            @foreach (\App\Enums\OrderStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
    </div>
    @if (request()->filled('status'))
        <a href="{{ route('orders.index') }}" class="btn-secondary">Réinitialiser</a>
    @endif
</form>

<div class="overflow-hidden rounded-xl bg-white shadow">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-4 py-3">Référence</th>
                @if ($isAdmin)<th class="px-4 py-3">Client</th>@endif
                <th class="px-4 py-3">Produit</th>
                <th class="px-4 py-3">Qté</th>
                <th class="px-4 py-3">Total</th>
                <th class="px-4 py-3">Statut</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($orders as $order)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium">{{ $order->reference }}</td>
                    @if ($isAdmin)<td class="px-4 py-3 text-slate-500">{{ $order->user->name }}</td>@endif
                    <td class="px-4 py-3">
                        <a href="{{ route('products.show', $order->product) }}" class="hover:text-indigo-600">{{ $order->product->name }}</a>
                    </td>
                    <td class="px-4 py-3">{{ $order->quantity }}</td>
                    <td class="px-4 py-3 font-medium">{{ number_format($order->total, 2, ',', ' ') }} €</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $order->status->badgeClasses() }}">
                            {{ $order->status->label() }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            @if (! $order->status->isFinal())
                                @can('update', $order)
                                    <a href="{{ route('orders.edit', $order) }}" class="btn-edit">Modifier</a>
                                @endcan

                                @can('cancel', $order)
                                    <form method="POST" action="{{ route('orders.cancel', $order) }}"
                                          onsubmit="return confirm('Annuler cette commande ?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-secondary !px-3 !py-1.5 text-xs">Annuler</button>
                                    </form>
                                @endcan
                            @endif

                            @can('delete', $order)
                                <form method="POST" action="{{ route('orders.destroy', $order) }}"
                                      onsubmit="return confirm('Supprimer définitivement cette commande ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Supprimer</button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $isAdmin ? 8 : 7 }}" class="px-4 py-10 text-center text-slate-400">Aucune commande.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $orders->links() }}</div>
@endsection
