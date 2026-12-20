<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'provider_id',
    'category_id',
    'name',
    'description',
    'price_type',
    'price_min',
    'price_max',
    'price_unit',
    'is_available',
])]
class ProviderService extends Model
{
    public const PRICE_FIXED = 'fixed';
    public const PRICE_RANGE = 'range';
    public const PRICE_STARTING_FROM = 'starting_from';

    protected function casts(): array
    {
        return [
            'price_min' => 'integer',
            'price_max' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ServiceImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getFormattedPriceAttribute(): string
    {
        $min = 'Rp ' . number_format($this->price_min, 0, ',', '.');

        return match ($this->price_type) {
            self::PRICE_RANGE => $this->price_max
                ? $min . ' – Rp ' . number_format($this->price_max, 0, ',', '.')
                : $min,
            self::PRICE_STARTING_FROM => 'Mulai ' . $min,
            default => $min,
        };
    }

    public function getPriceTypeLabelAttribute(): string
    {
        return config("tangani.price_types.{$this->price_type}", ucfirst($this->price_type));
    }
}
