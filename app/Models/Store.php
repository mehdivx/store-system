<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'description',
    'site_name',
    'logo_path',

    'phone',
    'whatsapp',
    'email',
    'address',

    'instagram_url',
    'facebook_url',
    'tiktok_url',
    'telegram_url',
    'x_url',

    'terms',
    'privacy_policy',

    'currency',
    'delivery_fee',
    'minimum_order',
    'accept_orders',
    'is_active',
])]
class Store extends Model
{
    use HasFactory, HasUlids;

    protected function casts(): array
    {
        return [
            'delivery_fee' => 'integer',
            'minimum_order' => 'integer',
            'accept_orders' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}