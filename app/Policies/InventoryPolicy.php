<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class InventoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('inventory.view');
    }

    public function update(User $user, Product $product): bool
    {
        return $user->hasPermission('inventory.update');
    }
}