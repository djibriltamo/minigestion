<?php

namespace App\Http\Controllers;

use App\Mail\OrderPlaced;
use Illuminate\Support\Facades\Mail;
use App\Enums\OrderStatus;
use App\Http\Requests\OrderRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use App\Notifications\OrderStatusChanged;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Order::class);
        $user = $request->user();

        $orders = Order::with(['user', 'product'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when(
                OrderStatus::tryFrom((string) $request->query('status')),
                fn ($q, $status) => $q->where('status', $status->value)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        Gate::authorize('create', Order::class);

        $product = Product::findOrFail($request->query('product'));

        if ($product->stock < 1) {
            return redirect()->route('products.show', $product)
                ->with('error', 'Ce produit est en rupture de stock.');
        }

        return view('orders.create', [
            'order' => new Order(['quantity' => 1]),
            'product' => $product,
            'maxQty' => min($product->stock, 100),
        ]);
    }

    public function store(OrderRequest $request)
    {
        Gate::authorize('create', Order::class);
        $data = $request->validated();

        // Transaction : si une étape échoue, TOUT est annulé (stock et commande)
        $order = DB::transaction(function () use ($request, $data) {
            // lockForUpdate : bloque la ligne pour éviter que deux achats simultanés vendent le même dernier article
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            if ($product->stock < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => "Stock insuffisant : il reste {$product->stock} article(s).",
                ]);
            }

            $product->update(['stock' => $product->stock - $data['quantity']]);

            return $request->user()->orders()->create([
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
                'unit_price' => $product->price, // prix figé au moment de l'achat
                'address' => $data['address'],
                'notes' => $data['notes'] ?? null,
            ]);
        });

        Mail::to($request->user())->send(new OrderPlaced($order->load(['user', 'product'])));

        return redirect()->route('orders.index')->with('success', 'Commande enregistrée.');
    }

    public function edit(Order $order)
    {
        Gate::authorize('update', $order);

        if ($order->status->isFinal()) {
            return $this->closed();
        }

        $product = $order->product;

        return view('orders.edit', [
            'order' => $order,
            'product' => $product,
            'maxQty' => min($product->stock + $order->quantity, 100),
        ]);
    }

    public function update(OrderRequest $request, Order $order)
    {
        Gate::authorize('update', $order);

        if ($order->status->isFinal()) {
            return $this->closed();
        }
        
        $previousStatus = $order->status;

        if ($order->status !== $previousStatus && $order->user_id !== $request->user()->id) {
            $order->user->notify(new OrderStatusChanged($order));
        }

        $data = $request->validated();

        DB::transaction(function () use ($request, $order, $data) {
            $product = Product::lockForUpdate()->findOrFail($order->product_id);

            // Ajustement du stock selon la différence de quantité
            $diff = $data['quantity'] - $order->quantity;

            if ($diff > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Stock insuffisant : il reste {$product->stock} article(s) en plus de votre commande.",
                ]);
            }

            $product->update(['stock' => $product->stock - $diff]);

            $order->fill(Arr::only($data, ['quantity', 'address', 'notes']));

            if ($request->user()->isAdmin() && isset($data['status'])) {
                $order->status = OrderStatus::from($data['status']);
            }

            $order->save();

            // Statut « Annulée » choisi par un admin : on remet tout en stock
            if ($order->status === OrderStatus::Cancelled) {
                $product->update(['stock' => $product->stock + $order->quantity]);
            }
        });

        return redirect()->route('orders.index')->with('success', 'Commande modifiée.');
    }

    public function cancel(Order $order)
    {
        Gate::authorize('cancel', $order);

        if ($order->status->isFinal()) {
            return $this->closed();
        }

        $order->cancel();

        return back()->with('success', 'Commande annulée, le stock a été remis à jour.');
    }

    public function destroy(Order $order)
    {
        Gate::authorize('delete', $order);

        DB::transaction(function () use ($order) {
            // Une commande en cours qu'on supprime libère ses articles
            if (! $order->status->isFinal()) {
                Product::whereKey($order->product_id)->increment('stock', $order->quantity);
            }

            $order->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Commande supprimée.');
    }

    private function closed()
    {
        return redirect()->route('orders.index')->with('error', 'Cette commande est clôturée.');
    }
}
