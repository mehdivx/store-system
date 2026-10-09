<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'code',
    'type',
    'value',
    'minimum_order',
    'usage_limit',
    'customer_usage_limit',
    'starts_at',
    'ends_at',
    'is_enabled',
])]
class Coupon extends Model
{
    use HasFactory, HasUlids, SoftDeletes;

    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'minimum_order' => 'integer',
            'usage_limit' => 'integer',
            'usage_count' => 'integer',
            'customer_usage_limit' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_enabled' => 'boolean',
        ];
    }

  

    public function scopeCurrentlyActive(
        Builder $query
    ): Builder {
        $now = now();

        return $query
            ->where('is_enabled', true)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now)
            ->whereColumn(
                'usage_count',
                '<',
                'usage_limit'
            );
    }

    public function getStatusAttribute(): string
    {
        if (! $this->is_enabled) {
            return 'disabled';
        }

        $now = now();

        if ($now->lt($this->starts_at)) {
            return 'scheduled';
        }

        if ($now->gt($this->ends_at)) {
            return 'expired';
        }

        if (
            (int) $this->usage_count >=
            (int) $this->usage_limit
        ) {
            return 'exhausted';
        }

        return 'active';
    }

    public function getRemainingUsageAttribute(): int
    {
        return max(
            0,
            (int) $this->usage_limit -
            (int) $this->usage_count
        );
    }

    public function isCurrentlyActive(): bool
    {
        if (! $this->is_enabled) {
            return false;
        }

        if (
            (int) $this->usage_count >=
            (int) $this->usage_limit
        ) {
            return false;
        }

        return now()->between(
            $this->starts_at,
            $this->ends_at
        );
    }

    public function usages(): HasMany
{
    return $this->hasMany(
        CouponUsage::class
    );
}
}