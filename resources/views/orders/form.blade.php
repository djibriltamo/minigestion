@csrf

<div class="grid gap-5 md:grid-cols-2">

    {{-- Champs DISABLED : affichés pour information, jamais modifiables --}}
    <div class="md:col-span-2">
        <label class="label">Produit</label>
        <input type="text" value="{{ $product->name }} ({{ $product->sku }})" class="input" disabled>
        @unless ($order->exists)
            <input type="hidden" name="product_id" value="{{ $product->id }}">
        @endunless
    </div>

    <div>
        <label class="label">Prix unitaire</label>
        <input type="text" class="input" disabled
               value="{{ number_format($order->exists ? $order->unit_price : $product->price, 2, ',', ' ') }} €">
    </div>

    <div>
        <label for="quantity" class="label">Quantité (max. {{ $maxQty }})</label>
        <input id="quantity" name="quantity" type="number" min="1" max="{{ $maxQty }}"
               value="{{ old('quantity', $order->quantity) }}" class="input" required
               data-price="{{ $order->exists ? $order->unit_price : $product->price }}">
        @error('quantity')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2 rounded-lg bg-indigo-50 px-4 py-3 text-sm">
        Total : <span id="total" class="text-lg font-bold text-indigo-700"></span>
    </div>

    {{-- Le statut n'est modifiable que par un admin : pour les autres, le select est désactivé --}}
    @if ($order->exists)
        <div class="md:col-span-2">
            <label for="status" class="label">Statut</label>
            <select id="status" name="status" class="input" @disabled(! auth()->user()->isAdmin())>
                @foreach (\App\Enums\OrderStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $order->status->value) === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
            @unless (auth()->user()->isAdmin())
                <p class="mt-1 text-xs text-slate-400">Seul un administrateur peut changer le statut.</p>
            @endunless
            @error('status')<p class="error">{{ $message }}</p>@enderror
        </div>
    @endif

    <div class="md:col-span-2">
        <label for="address" class="label">Adresse de livraison</label>
        <input id="address" name="address" type="text" value="{{ old('address', $order->address) }}" class="input" required>
        @error('address')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label for="notes" class="label">Notes (facultatif)</label>
        <textarea id="notes" name="notes" rows="3" class="input">{{ old('notes', $order->notes) }}</textarea>
        @error('notes')<p class="error">{{ $message }}</p>@enderror
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="btn-primary disabled:opacity-50">{{ $submit }}</button>
    <a href="{{ route('orders.index') }}" class="btn-secondary">Annuler</a>
</div>

@push('scripts')
<script>
    // Total calculé en direct pendant la saisie de la quantité
    const qty = document.getElementById('quantity');
    const total = document.getElementById('total');

    const refresh = () => {
        const amount = (parseFloat(qty.dataset.price) || 0) * (parseInt(qty.value) || 0);
        total.textContent = amount.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
    };

    qty.addEventListener('input', refresh);
    refresh();
</script>
@endpush
