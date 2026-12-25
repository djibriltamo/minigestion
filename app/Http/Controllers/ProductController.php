<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->search($request->query('q'))
            ->inCategory($request->query('category'))
            ->latest()
            ->paginate(10)
            ->withQueryString(); // garde ?q=...&category=... dans les liens de pagination

        return view('products.index', compact('products'));
    }

    // Appelée en JavaScript pendant la frappe : renvoie du JSON
    public function suggest(Request $request)
    {
        $term = trim((string) $request->query('q'));

        if (mb_strlen($term) < 2) {
            return response()->json([]);
        }

        return response()->json(
            Product::search($term)->orderBy('name')->limit(6)->get(['id', 'name', 'brand'])
        );
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function create()
    {
        return view('products.create', [
            'product' => new Product(['stock' => 0]),
            'brands' => $this->brands(),
        ]);
    }

    public function store(ProductRequest $request)
    {
        Cache::forget('products.brands');

        $data = $request->safe()->except('image');
        $data['sku'] = 'PRD-' . Str::upper(Str::random(8));

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produit ajouté.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product' => $product,
            'brands' => $this->brands(),
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        Cache::forget('products.brands');

        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            // on supprime l'ancienne image avant de stocker la nouvelle
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produit modifié.');
    }

    public function destroy(Product $product)
    {
        Cache::forget('products.brands');

        if ($product->orders()->exists()) {
            return back()->with('error', 'Impossible de supprimer ce produit : il a des commandes.');
        }

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produit supprimé.');
    }

    private function brands()
    {
        return Cache::remember('products.brands', 600, fn () =>
            Product::whereNotNull('brand')->distinct()->orderBy('brand')->pluck('brand')
        );
    }
}
