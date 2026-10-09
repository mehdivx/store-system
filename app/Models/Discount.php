<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Discount extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'product_id',
        'type',
        'value',
        'starts_at',
        'ends_at',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_enabled' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeCurrentlyActive(Builder $query): Builder
    {
        $now = now();

        return $query
            ->where('is_enabled', true)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now);
    }

    public function getStatusAttribute(): string
    {
        $now = now();

        if (! $this->is_enabled) {
            return 'disabled';
        }

        if ($now->lt($this->starts_at)) {
            return 'scheduled';
        }

        if ($now->gt($this->ends_at)) {
            return 'expired';
        }

        return 'active';
    }

    public function isCurrentlyActive(): bool
    {
        return $this->is_enabled
            && now()->between(
                $this->starts_at,
                $this->ends_at
            );
    }

    public function discountedPrice(?int $price = null): int
    {
        $price ??= $this->product->price;

        if ($this->type === 'percentage') {
            return (int) round(
                $price - ($price * $this->value / 100)
            );
        }

        return max(
            0,
            $price - $this->value
        );
    }
}