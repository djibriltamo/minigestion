@extends('layouts.app')
@section('title', $product->name)

@section('content')
<a href="{{ route('products.index') }}" class="mb-4 inline-block text-sm text-indigo-600 hover:underline">← Retour aux produits</a>

<div class="grid gap-8 rounded-xl bg-white p-6 shadow md:grid-cols-2">
    <div>
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full rounded-xl object-cover">
        @else
            <div class="flex aspect-square items-center justify-center rounded-xl bg-slate-100 text-6xl font-bold text-slate-300">
                {{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}
            </div>
        @endif
    </div>

    <div>
        <p class="text-xs uppercase tracking-wide text-slate-400">
            {{ \App\Models\Product::CATEGORIES[$product->category] ?? $product->category }}
            @if ($product->brand) · {{ $product->brand }} @endif
        </p>
        <h1 class="mt-1 text-2xl font-bold">{{ $product->name }}</h1>
        <p class="mt-1 text-xs text-slate-400">Réf. {{ $product->sku }}</p>

        <p class="mt-4 text-3xl font-bold text-indigo-600">{{ $product->formatted_price }}</p>

        <span class="mt-3 inline-block rounded-full px-2.5 py-1 text-xs font-medium {{ $product->stockClasses() }}">
            {{ $product->stock === 0 ? 'Rupture de stock' : $product->stock . ' en stock' }}
        </span>

        <p class="mt-6 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $product->description }}</p>

        <div class="mt-8">
            @auth
                @can('place-orders')
                    @if ($product->stock > 0)
                        <a href="{{ route('orders.create', ['product' => $product->id]) }}" class="btn-primary">Acheter</a>
                    @else
                        <span class="text-sm font-medium text-red-600">Produit indisponible</span>
                    @endif
                @else
                    <p class="text-sm text-slate-500">Votre compte visiteur permet uniquement de consulter le catalogue.</p>
                @endcan
            @else
                <a href="{{ route('login') }}" class="btn-primary">Se connecter pour acheter</a>
            @endauth
        </div>
    </div>
</div>
@endsection
