<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'En attente⛔️',
            self::Paid => 'Payé✅',
            self::Failed => 'Échec❌',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-700',
            self::Paid => 'bg-green-100 text-green-700',
            self::Failed => 'bg-red-100 text-red-700',
        };
    }
}
