<?php

namespace App\Policies;

use App\Models\Discount;
use App\Models\User;

class DiscountPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('discounts.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('discounts.create');
    }

    public function update(User $user, Discount $discount): bool
    {
        return $user->hasPermission('discounts.update');
    }

    public function delete(User $user, Discount $discount): bool
    {
        return $user->hasPermission('discounts.delete');
    }

    public function toggle(User $user, Discount $discount): bool
    {
        return $user->hasPermission('discounts.toggle');
    }
}