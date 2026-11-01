<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Support\RememberCookieManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use RuntimeException;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(
        Request $request,
        RememberCookieManager $rememberCookieManager
    ): RedirectResponse {
        try {
            $googleUser = Socialite::driver('google')->user();

            $googleId = $googleUser->getId();
            $email = strtolower(trim($googleUser->getEmail() ?? ''));
            $name = trim($googleUser->getName() ?? '');

            if (! $googleId || $email === '') {
                return redirect('/login')->withErrors([
                    'email' => 'تعذّر الحصول على بيانات حساب Google.',
                ]);
            }

            // التأكد من أن Google أكد ملكية البريد الإلكتروني.
            $googleEmailVerified = (bool) (
                $googleUser->user['verified_email'] ?? false
            );

            if (! $googleEmailVerified) {
                return redirect('/login')->withErrors([
                    'email' => 'يجب أن يكون بريد Google موثّقًا لتسجيل الدخول.',
                ]);
            }

            $user = DB::transaction(function () use (
                $googleId,
                $email,
                $name
            ) {
                // البحث عن حساب Google المرتبط مسبقاً.
                $user = User::query()
                    ->where('google_id', $googleId)
                    ->first();

                if ($user) {
                    return $user;
                }

                // البحث عن حساب موجود بالبريد نفسه.
                $user = User::query()
                    ->where('email', $email)
                    ->first();

                if ($user) {
                    if ($user->google_id) {
                        throw new RuntimeException(
                            'Google account conflict.'
                        );
                    }

                    // ربط الحساب بعد التحقق من بريد Google.
                    $user->google_id = $googleId;

                    if (! $user->email_verified_at) {
                        $user->email_verified_at = now();
                    }

                    $user->save();

                    return $user;
                }

                // إنشاء حساب جديد.
                $customerRole = Role::query()
                    ->where('slug', 'customer')
                    ->firstOrFail();

                $user = User::create([
                    'name' => $name !== '' ? $name : 'Google User',
                    'email' => $email,
                    'google_id' => $googleId,
                    'password' => bin2hex(random_bytes(32)),
                    'email_verified_at' => now(),
                ]);

                $user->roles()->attach($customerRole->id);

                return $user;
            });

            // تسجيل الدخول دون Remember Cookie الافتراضية.
            Auth::login($user, false);

            // تجديد معرّف الجلسة لمنع Session Fixation.
            $request->session()->regenerate();

            // تحديد صلاحية Remember Me لمدة 30 يوماً.
            $expiresAt = now()->addDays(30);

            // إنشاء توكن جديد وتسجيل وقت تدويره.
            $user->forceFill([
                'remember_token' => Str::random(60),
                'remember_expires_at' => $expiresAt,
                'remember_token_rotated_at' => now(),
            ])->save();

            // إصدار Remember Cookie من خلال الخدمة المخصصة.
            $rememberCookieManager->queue($user);

            return redirect('/')
                ->with(
                    'status',
                    'تم تسجيل الدخول عبر Google بنجاح.'
                );

        } catch (Throwable $e) {
            report($e);

            return redirect('/login')->withErrors([
                'email' => 'تعذّر تسجيل الدخول عبر Google. حاول مرة أخرى.',
            ]);
        }
    }
}
