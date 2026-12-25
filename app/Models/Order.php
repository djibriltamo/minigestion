<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => 'pending',
    ];

    protected $fillable = ['product_id', 'quantity', 'unit_price', 'status', 'address', 'notes'];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'unit_price' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // $order->reference : CMD-00042
    protected function reference(): Attribute
    {
        return Attribute::get(fn () => 'CMD-'.Str::padLeft((string) $this->id, 5, '0'));
    }

    // $order->total : prix figé x quantité
    protected function total(): Attribute
    {
        return Attribute::get(fn () => round((float) $this->unit_price * $this->quantity, 2));
    }

    // Annulation : on remet les articles en stock ET on change le statut, en une seule transaction
    public function cancel(): void
    {
        DB::transaction(function () {
            Product::whereKey($this->product_id)->increment('stock', $this->quantity);
            $this->update(['status' => OrderStatus::Cancelled]);
        });
    }
}
