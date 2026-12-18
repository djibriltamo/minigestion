@csrf

<div class="grid gap-5 md:grid-cols-2">

    {{-- Champ DISABLED : visible mais non modifiable, et NON envoyé au serveur --}}
    @if ($product->exists)
        <div class="md:col-span-2">
            <label class="label">Référence (SKU)</label>
            <input type="text" value="{{ $product->sku }}" class="input" disabled>
            <p class="mt-1 text-xs text-slate-400">Générée automatiquement, non modifiable.</p>
        </div>
    @endif

    <div>
        <label for="name" class="label">Nom</label>
        <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" class="input" required>
        @error('name')<p class="error">{{ $message }}</p>@enderror
    </div>

    {{-- Autocomplétion native : input + datalist --}}
    <div>
        <label for="brand" class="label">Marque</label>
        <input id="brand" name="brand" type="text" list="brands" autocomplete="off"
               value="{{ old('brand', $product->brand) }}" class="input" placeholder="Commencez à taper…">
        <datalist id="brands">
            @foreach ($brands as $brand)
                <option value="{{ $brand }}"></option>
            @endforeach
        </datalist>
        @error('brand')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="category" class="label">Catégorie</label>
        <select id="category" name="category" class="input" required>
            <option value="" disabled @selected(! old('category', $product->category))>— Choisir —</option>
            @foreach (\App\Models\Product::CATEGORIES as $value => $label)
                <option value="{{ $value }}" @selected(old('category', $product->category) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('category')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="price" class="label">Prix</label>
            <input id="price" name="price" type="number" step="0.01" min="0"
                   value="{{ old('price', $product->price) }}" class="input" required>
            @error('price')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="stock" class="label">Stock</label>
            <input id="stock" name="stock" type="number" min="0"
                   value="{{ old('stock', $product->stock) }}" class="input" required>
            @error('stock')<p class="error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="md:col-span-2">
        <label for="description" class="label">Description</label>
        <textarea id="description" name="description" rows="4" class="input">{{ old('description', $product->description) }}</textarea>
        @error('description')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label for="image" class="label">Image (JPG, PNG ou WebP, 2 Mo max)</label>
        <input id="image" name="image" type="file" accept="image/*"
               class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100">
        @error('image')<p class="error">{{ $message }}</p>@enderror

        <img id="preview" src="{{ $product->image_url }}" alt="Aperçu"
             class="mt-4 h-32 w-32 rounded-lg object-cover {{ $product->image_url ? '' : 'hidden' }}">
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="btn-primary disabled:opacity-50">{{ $submit }}</button>
    <a href="{{ route('products.index') }}" class="btn-secondary">Annuler</a>
</div>

@push('scripts')
<script>
    // Aperçu de l'image choisie, avant l'envoi
    document.getElementById('image').addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const preview = document.getElementById('preview');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    });
</script>
@endpush
