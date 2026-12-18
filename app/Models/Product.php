<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    public const CATEGORIES = [
        'informatique' => 'Informatique',
        'telephonie' => 'Téléphonie',
        'accessoires' => 'Accessoires',
        'maison' => 'Maison',
    ];

    protected $fillable = [
        'sku', 'name', 'brand', 'category', 'description', 'price', 'stock', 'image_path',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    // $product->image_url : accessor qui construit l'URL publique de l'image
    protected function imageUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->image_path ? asset('storage/' . $this->image_path) : null
        );
    }

    // $product->formatted_price (la devise se change ici, en un seul endroit)
    protected function formattedPrice(): Attribute
    {
        return Attribute::get(fn () => number_format($this->price, 2, ',', ' ') . ' €');
    }

    public function stockClasses(): string
    {
        return match (true) {
            $this->stock === 0 => 'bg-red-100 text-red-700',
            $this->stock <= 5 => 'bg-amber-100 text-amber-700',
            default => 'bg-green-100 text-green-700',
        };
    }

    // Scopes : Product::search('clavier')->inCategory('accessoires')
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, function ($q) use ($term) {
            $q->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('brand', 'like', "%{$term}%")
                  ->orWhere('sku', 'like', "%{$term}%");
            });
        });
    }

    public function scopeInCategory(Builder $query, ?string $category): Builder
    {
        return $query->when($category, fn ($q) => $q->where('category', $category));
    }
}
