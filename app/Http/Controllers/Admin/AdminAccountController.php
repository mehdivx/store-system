<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\RememberCookieManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Illuminate\Support\Facades\Cookie;
class AdminAccountController extends Controller
{
    public function edit(Request $request): Response
    {
        $user = $request->user();

        abort_unless(
            $user && $user->hasRole('admin'),
            SymfonyResponse::HTTP_FORBIDDEN,
            'حدث خطأ'
        );

        return response()
            ->view('admin.account', [
                'user' => $user,
            ])
            ->header(
                'Cache-Control',
                'no-store, no-cache, must-revalidate, max-age=0'
            )
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user && $user->hasRole('admin'),
            SymfonyResponse::HTTP_FORBIDDEN,
            'حدث خطأ'
        );

        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(trim(
                (string) $request->input('email')
            )),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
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
        $email = $validated['email'];

        // لا يمكن تغيير بريد حساب Google.
        if ($user->google_id && $email !== $user->email) {
            return back()
                ->withErrors([
                    'email' =>
                        'لا يمكن تغيير البريد الإلكتروني المرتبط بحساب Google.',
                ])
                ->withInput();
        }

        $emailChanged = $email !== $user->email;

        DB::transaction(function () use (
            $user,
            $name,
            $email,
            $emailChanged
        ) {
            $user->name = $name;

            if (! $user->google_id) {
                $user->email = $email;
            }

            if ($emailChanged) {
                $user->email_verified_at = null;
            }

            $user->save();
        });

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        $message = $emailChanged
            ? 'تم تحديث معلوماتك. أرسلنا رابط تأكيد إلى بريدك الإلكتروني الجديد.'
            : 'تم تحديث معلومات حسابك بنجاح.';

        return back()->with('status', $message);
    }

    public function updatePassword(
        Request $request,
        RememberCookieManager $rememberCookieManager
    ): RedirectResponse {
        $user = $request->user();

        abort_unless(
            $user && $user->hasRole('admin'),
            SymfonyResponse::HTTP_FORBIDDEN,
            'حدث خطأ'
        );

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
            return back()
                ->withErrors([
                    'current_password' =>
                        'كلمة المرور الحالية غير صحيحة.',
                ]);
        }

        $expiresAt = now()->addDays(30);

        // تغيير كلمة المرور وإصدار Remember Token جديد.
        $user->password = $validated['new_password'];

        $user->forceFill([
            'remember_token' => Str::random(60),
            'remember_expires_at' => $expiresAt,
            'remember_token_rotated_at' => now(),
        ])->save();

        // حذف الجلسات الأخرى مع الإبقاء على الجلسة الحالية.
        if (config('session.driver') === 'database') {
            DB::table(config('session.table'))
                ->where('user_id', $user->getAuthIdentifier())
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        // تجديد معرّف الجلسة الحالية.
        $request->session()->regenerate();

        // إصدار Remember Cookie جديدة.
        $rememberCookieManager->queue($user);

        return back()->with(
            'status',
            'تم تغيير كلمة المرور بنجاح.'
        );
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
}
