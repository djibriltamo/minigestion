<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'employee_id', 'paid_by', 'period', 'amount',
        'status', 'reference', 'failure_reason', 'paid_at',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    protected function casts(): array
    {
        return [
            'status' => PaymentStatus::class,
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function payer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    // Accepte "2026-12" et ignore toute valeur invalide (retourne le mois courant)
    public static function normalizePeriod(?string $period): string
    {
        return $period && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period)
            ? $period
            : now()->format('Y-m');
    }
}
