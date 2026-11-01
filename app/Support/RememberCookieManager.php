<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class RememberCookieManager
{
    public function queue(User $user): void
    {
        // جلب أحدث بيانات المستخدم من قاعدة البيانات.
        $user->refresh();

        $expiresAt = $user->remember_expires_at;

        if (
            ! $expiresAt ||
            $expiresAt->isPast() ||
            ! $user->getRememberToken()
        ) {
            return;
        }

        $guard = Auth::guard('web');

        $remainingSeconds = now()->diffInSeconds(
            $expiresAt,
            false
        );

        if ($remainingSeconds <= 0) {
            return;
        }

        $minutes = max(
            1,
            (int) ceil($remainingSeconds / 60)
        );

        $value = implode('|', [
            $user->getAuthIdentifier(),
            $user->getRememberToken(),
            $guard->hashPasswordForCookie(
                $user->getAuthPassword()
            ),
        ]);

        Cookie::queue(
            Cookie::make(
                $guard->getRecallerName(),
                $value,
                $minutes,
                config('session.path', '/'),
                config('session.domain'),
                config('session.secure'),
                true,
                false,
                config('session.same_site', 'lax')
            )
        );
    }
}