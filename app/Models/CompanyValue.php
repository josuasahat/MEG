<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'icon',
        'color',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('id');
    }

    /**
     */
    public function getColorClassesAttribute(): array
    {
        return match ($this->color) {
            'navy' => ['text' => 'text-brand-navy', 'bg' => 'bg-brand-navy/10'],
            'teal' => ['text' => 'text-brand-teal', 'bg' => 'bg-brand-teal/10'],
            default => ['text' => 'text-brand-gold', 'bg' => 'bg-brand-gold/10'],
        };
    }
}
