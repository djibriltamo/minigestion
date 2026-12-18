@extends('layouts.app')
@section('title', 'Produits')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold">Produits</h1>
        <p class="text-sm text-slate-500">{{ $products->total() }} produit(s)</p>
    </div>

    @can('manage-content')
        <a href="{{ route('products.create') }}" class="btn-primary">+ Ajouter un produit</a>
    @endcan
</div>

{{-- Recherche + filtre --}}
<form method="GET" action="{{ route('products.index') }}"
      class="mb-6 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow">
    <div class="relative min-w-64 flex-1">
        <label for="q" class="label">Rechercher</label>
        <input id="q" name="q" type="text" value="{{ request('q') }}" autocomplete="off"
               placeholder="Nom, marque ou référence…" class="input">
        <ul id="suggestions"
            class="absolute z-10 mt-1 hidden w-full overflow-hidden rounded-lg border border-slate-200 bg-white text-sm shadow-lg"></ul>
    </div>

    <div>
        <label for="category" class="label">Catégorie</label>
        <select id="category" name="category" class="input">
            <option value="">Toutes</option>
            @foreach (\App\Models\Product::CATEGORIES as $value => $label)
                <option value="{{ $value }}" @selected(request('category') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn-primary">Rechercher</button>

    @if (request()->hasAny(['q', 'category']))
        <a href="{{ route('products.index') }}" class="btn-secondary">Réinitialiser</a>
    @endif
</form>

<div class="overflow-hidden rounded-xl bg-white shadow">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-4 py-3">Image</th>
                <th class="px-4 py-3">Produit</th>
                <th class="px-4 py-3">Catégorie</th>
                <th class="px-4 py-3">Prix</th>
                <th class="px-4 py-3">Stock</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($products as $product)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                 class="h-12 w-12 rounded-lg object-cover">
                        @else
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-slate-100 text-sm font-bold text-slate-400">
                                {{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}
                            </div>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('products.show', $product) }}" class="font-medium hover:text-indigo-600">
                            {{ $product->name }}
                        </a>
                        <p class="text-xs text-slate-400">{{ $product->sku }}@if ($product->brand) · {{ $product->brand }}@endif</p>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ \App\Models\Product::CATEGORIES[$product->category] ?? $product->category }}</td>
                    <td class="px-4 py-3 font-medium">{{ $product->formatted_price }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $product->stockClasses() }}">
                            {{ $product->stock === 0 ? 'Rupture' : $product->stock }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('products.show', $product) }}" class="btn-secondary !px-3 !py-1.5 text-xs">Voir</a>

                            @can('manage-content')
                                <a href="{{ route('products.edit', $product) }}" class="btn-edit">Modifier</a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}"
                                      onsubmit="return confirm('Supprimer ce produit ?')">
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
                    <td colspan="6" class="px-4 py-10 text-center text-slate-400">Aucun produit trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $products->links() }}</div>
@endsection

@push('scripts')
<script>
(() => {
    const input = document.getElementById('q');
    const box = document.getElementById('suggestions');
    let timer;

    input.addEventListener('input', () => {
        clearTimeout(timer); // "debounce" : on attend 250 ms après la dernière frappe
        const term = input.value.trim();

        if (term.length < 2) {
            box.classList.add('hidden');
            return;
        }

        timer = setTimeout(async () => {
            const url = `{{ route('products.suggest') }}?q=${encodeURIComponent(term)}`;
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const items = await res.json();

            box.innerHTML = '';
            items.forEach((item) => {
                const li = document.createElement('li');
                li.textContent = item.name + (item.brand ? ' · ' + item.brand : ''); // textContent = pas de faille XSS
                li.className = 'cursor-pointer px-3 py-2 hover:bg-indigo-50';
                li.addEventListener('click', () => {
                    input.value = item.name;
                    box.classList.add('hidden');
                    input.form.submit();
                });
                box.appendChild(li);
            });

            box.classList.toggle('hidden', items.length === 0);
        }, 250);
    });

    document.addEventListener('click', (e) => {
        if (e.target !== input && !box.contains(e.target)) box.classList.add('hidden');
    });
})();
</script>
@endpush
