<?php

namespace App\Http\Controllers;

use App\Support\RememberCookieManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cookie;
class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user()->loadCount([
            'orders',
            'favorites',
        ]);

        $ordersCount = $user->orders_count;
        $favoritesCount = $user->favorites_count;

        return view('profile', compact(
            'user',
            'ordersCount',
            'favoritesCount'
        ));
    }

    public function update(
        Request $request
    ): JsonResponse|RedirectResponse {
        $user = $request->user();

        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(trim(
                (string) $request->input('email')
            )),
            'phone' => $this->normalizePhone(
                (string) $request->input('phone')
            ),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],

            'phone' => [
                'required',
                'string',
                'regex:/^\+9647\d{9}$/',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $name = $validated['name'];
        $phone = $validated['phone'];
        $email = $validated['email'];

        // لا يمكن تغيير بريد حساب Google من الملف الشخصي.
        if ($user->google_id && $email !== $user->email) {
            return response()->json([
                'message' =>
                    'لا يمكن تغيير البريد الإلكتروني المرتبط بحساب Google.',
                'errors' => [
                    'email' => [
                        'لا يمكن تغيير البريد الإلكتروني المرتبط بحساب Google.',
                    ],
                ],
            ], 422);
        }

        $emailChanged = $email !== $user->email;

        $user->name = $name;
        $user->phone = $phone;

        if (! $user->google_id) {
            $user->email = $email;
        }

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        $message = $emailChanged
            ? 'تم تحديث معلوماتك. أرسلنا رابط تأكيد إلى بريدك الإلكتروني الجديد.'
            : 'تم تحديث معلومات حسابك بنجاح.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'initial' => mb_substr($user->name, 0, 1),
                ],
            ]);
        }

        return redirect()
            ->route('profile')
            ->with('status', $message);
    }

    public function updatePassword(
        Request $request,
        RememberCookieManager $rememberCookieManager
    ): JsonResponse|RedirectResponse {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => [
                'required',
                'string',
            ],

            'new_password' => [
                'required',
                'confirmed',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        if (! Hash::check(
            $validated['current_password'],
            $user->password
        )) {
            return response()->json([
                'message' => 'كلمة المرور الحالية غير صحيحة.',
                'errors' => [
                    'current_password' => [
                        'كلمة المرور الحالية غير صحيحة.',
                    ],
                ],
            ], 422);
        }

        $expiresAt = now()->addDays(30);

        // تحديث كلمة المرور وإصدار Remember Token جديد.
        $user->password = $validated['new_password'];

        $user->forceFill([
            'remember_token' => Str::random(60),
            'remember_expires_at' => $expiresAt,
            'remember_token_rotated_at' => now(),
        ])->save();

        // حذف الجلسات الأخرى مع الاحتفاظ بالجلسة الحالية.
        if (config('session.driver') === 'database') {
            DB::table(config('session.table'))
                ->where('user_id', $user->getAuthIdentifier())
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        // تجديد معرّف الجلسة الحالية.
        $request->session()->regenerate();

        // إصدار Remember Cookie جديدة بصلاحيتها المتبقية.
        $rememberCookieManager->queue($user);

        $message = 'تم تغيير كلمة المرور بنجاح.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('profile')
            ->with('status', $message);
    }

public function logout(Request $request): RedirectResponse
{
    $user = $request->user();

    if ($user) {
        // إبطال رموز Remember Me السابقة.
        $user->forceFill([
            'remember_token' => Str::random(60),
            'remember_expires_at' => null,
            'remember_token_rotated_at' => null,
        ])->save();
    }

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // حذف Remember Cookie من المتصفح.
    Cookie::queue(
        Cookie::forget(
            Auth::guard('web')->getRecallerName(),
            config('session.path', '/'),
            config('session.domain')
        )
    );

    return redirect('/')
        ->with('status', 'تم تسجيل الخروج بنجاح.');
}
    private function normalizePhone(string $phone): string
    {
        $phone = trim($phone);

        if (str_starts_with($phone, '07')) {
            return '+964' . substr($phone, 1);
        }

        if (str_starts_with($phone, '00964')) {
            return '+964' . substr($phone, 5);
        }

        return $phone;
    }
}
