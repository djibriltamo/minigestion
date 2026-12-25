<?php

namespace App\Models;

use Database\Factories\EmployeeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    /** @use HasFactory<EmployeeFactory> */
    use HasFactory;

    public const POSITIONS = [
        'developer' => 'Développeur',
        'accountant' => 'Comptable',
        'sales' => 'Commercial',
        'support' => 'Support client',
        'manager' => 'Manager',
    ];

    protected $fillable = ['name', 'email', 'position', 'salary', 'payment_account', 'is_active', 'contract_path'];

    protected function casts(): array
    {
        return [
            'salary' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
