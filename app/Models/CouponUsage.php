<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'coupon_id',
    'user_id',
    'order_id',
    'code_snapshot',
    'discount_type',
    'discount_value',
    'order_subtotal',
    'discount_amount',
    'customer_name',
    'customer_email',
    'customer_phone',
    'ip_address',
    'user_agent',
    'used_at',
])]
class CouponUsage extends Model
{
    use HasFactory, HasUlids;

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'order_subtotal' => 'integer',
            'discount_amount' => 'integer',
            'used_at' => 'datetime',
        ];
    }


    public function coupon(): BelongsTo
{
    return $this->belongsTo(
        Coupon::class
    );
}

public function user(): BelongsTo
{
    return $this->belongsTo(
        User::class
    );
}

public function order(): BelongsTo
{
    return $this->belongsTo(
        Order::class
    );
}
}