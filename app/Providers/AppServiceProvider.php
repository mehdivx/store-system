<?php

namespace App\Providers;

use App\Models\Product;
use App\Policies\InventoryPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use App\Support\EncryptedUrl;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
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
      if (! app()->environment('testing')) {
    URL::formatPathUsing(function ($path, $route) {
        if (! $route) {
            return $path;
        }

        $uri = $route->uri();

       if (
            $uri === 'auth/google'
            || $uri === 'auth/google/callback'
            || $uri === 'email/verify/{id}/{hash}'
            || $uri === 'up'
            || str_starts_with($uri, 'storage/')
        ) {
            return $path;
        }
$normalizedPath = '/' . ltrim($path, '/');

return '/' . app(\App\Support\EncryptedUrl::class)
    ->encrypt($normalizedPath);
    });
}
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
