<x-mail::message>
# Merci pour votre commande !

Bonjour {{ $order->user->name }},

Votre commande **{{ $order->reference }}** a bien été enregistrée.

<x-mail::table>
| Produit | Quantité | Total |
| :------ | :------: | ----: |
| {{ $order->product->name }} | {{ $order->quantity }} | {{ money($order->total) }} |
</x-mail::table>

**Adresse de livraison :** {{ $order->address }}

<x-mail::button :url="route('orders.index')">
Voir mes commandes
</x-mail::button>

Cordialement,<br>
{{ config('app.name') }}
</x-mail::message>
