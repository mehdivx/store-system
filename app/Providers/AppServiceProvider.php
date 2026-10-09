<?php

namespace App\Providers;

use App\Models\Product;
use App\Policies\InventoryPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('inventory.viewAny', function ($user): bool {
            return app(InventoryPolicy::class)->viewAny($user);
        });

        Gate::define('inventory.update', function (
            $user,
            Product $product
        ): bool {
            return app(InventoryPolicy::class)->update(
                $user,
                $product
            );
        });
    }
}
