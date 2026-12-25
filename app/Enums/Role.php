<?php

namespace App\Enums;

enum Role: string
{
    case Visitor = 'visitor';
    case User = 'user';
    case Admin = 'admin';
    case SuperAdmin = 'super-admin';

    public function label(): string
    {
        return match ($this) {
            self::Visitor => 'Visiteur',
            self::User => 'Utilisateur',
            self::Admin => 'Administrateur',
            self::SuperAdmin => 'Super-administrateur',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Visitor => 'bg-slate-100 text-slate-600',
            self::User => 'bg-blue-100 text-blue-700',
            self::Admin => 'bg-amber-100 text-amber-700',
            self::SuperAdmin => 'bg-red-100 text-red-700',
        };
    }
}
