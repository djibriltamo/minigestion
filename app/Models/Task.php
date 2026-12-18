<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    public const STATUSES = [
        'todo' => 'A faire',
        'in_progress' => 'En cours',
        'done' => 'Terminée'
    ];

    public const PRIORITIES = [
        'low' => 'Basse',
        'medium' => 'Moyenne',
        'high' => 'Haute',
    ];

    protected $fillable = ['title', 'description', 'status', 'priority', 'due_date'];

    protected function casts(): array
    {
        return ['due_date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusClasses(): string
    {
        return match ($this->status) {
            'done' => 'bg-green-100 text-green-700',
            'in_progress' => 'bg-amber-100 text-amber-700',
            default => 'bg-slate-100 text-slate-600',
        };
    }

    public function priorityClasses(): string
    {
        return match ($this->priority) {
            'high' => 'bg-red-100 text-red-700',
            'medium' => 'bg-green-100 text-green-700',
            default => 'bg-slate-100 text-slate-600',
        };
    }
}