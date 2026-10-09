<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;

class CartPricingService
{
    /**
     * Get the current unit price of a product.
     */
    public function currentUnitPrice(
        Product $product
    ): int {
        if ($product->activeDiscount) {
            return (int) $product
                ->activeDiscount
                ->discountedPrice();
        }

        return (int) $product->price;
    }

    /**
     * Calculate cart subtotal.
     */
    public function subtotal(
        Collection $items
    ): int {
        $subtotal = 0;

        foreach ($items as $item) {
            if (! $item->product) {
                continue;
            }

            $unitPrice = $this->currentUnitPrice(
                $item->product
            );

            $subtotal +=
                $unitPrice *
                (int) $item->quantity;
        }

        return $subtotal;
    }

    /**
     * Load customer's cart with current product pricing.
     */
    public function cartFor(
        User $user
    ): Collection {
        return $user
            ->cartItems()
            ->with([
                'product.activeDiscount',
            ])
            ->get();
    }
}