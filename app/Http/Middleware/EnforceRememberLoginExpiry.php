<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\RememberCookieManager;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnforceRememberLoginExpiry
{
    public function __construct(
        private RememberCookieManager $rememberCookieManager
    ) {}

    public function handle(
        Request $request,
        Closure $next
    ): Response {
        if (! Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        if (! $user instanceof User) {
            return $this->expireSession($request);
        }

        $expiresAt = $user->remember_expires_at;

        if (
            ! $expiresAt ||
            $expiresAt->isPast() ||
            ! $user->getRememberToken()
        ) {
            return $this->expireSession($request);
        }

        $rotatedAt = $user->remember_token_rotated_at;

        $rotationDue = ! $rotatedAt ||
            $rotatedAt->lte(now()->subDay());

        if (! $rotationDue) {
            return $next($request);
        }

        $rotation = DB::transaction(function () use ($user) {
            $lockedUser = User::query()
                ->whereKey($user->getAuthIdentifier())
                ->lockForUpdate()
                ->first();

            if (! $lockedUser) {
                return [
                    'expired' => true,
                    'rotated' => false,
                    'user' => null,
                ];
            }

            $expiresAt = $lockedUser->remember_expires_at;

            if (
                ! $expiresAt ||
                $expiresAt->isPast() ||
                ! $lockedUser->getRememberToken()
            ) {
                return [
                    'expired' => true,
                    'rotated' => false,
                    'user' => $lockedUser,
                ];
            }

            $rotatedAt = $lockedUser->remember_token_rotated_at;

            $rotationDue = ! $rotatedAt ||
                $rotatedAt->lte(now()->subDay());

            if (! $rotationDue) {
                return [
                    'expired' => false,
                    'rotated' => false,
                    'user' => $lockedUser,
                ];
            }

            $lockedUser->forceFill([
                'remember_token' => Str::random(60),
                'remember_token_rotated_at' => now(),
            ])->save();

            return [
                'expired' => false,
                'rotated' => true,
                'user' => $lockedUser,
            ];
        });

        if ($rotation['expired']) {
            return $this->expireSession($request);
        }

        if ($rotation['rotated']) {
            $this->rememberCookieManager->queue(
                $rotation['user']
            );
        }

        return $next($request);
    }

    private function expireSession(Request $request): Response
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Cookie::queue(
            Cookie::forget(
                Auth::guard('web')->getRecallerName(),
                config('session.path', '/'),
                config('session.domain')
            )
        );

        return redirect()->route('login');
    }
}