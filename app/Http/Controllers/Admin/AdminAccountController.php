<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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

class AdminAccountController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show Admin Account
    |--------------------------------------------------------------------------
    */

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
            ->header(
                'Pragma',
                'no-cache'
            )
            ->header(
                'Expires',
                '0'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Admin Information
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request
    ): RedirectResponse {
        $user = $request->user();

        abort_unless(
            $user && $user->hasRole('admin'),
            SymfonyResponse::HTTP_FORBIDDEN,
            'حدث خطأ'
        );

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
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],
        ]);

        $name = trim($validated['name']);
        $email = strtolower(trim($validated['email']));

        /*
        |--------------------------------------------------------------------------
        | Google-linked account
        |--------------------------------------------------------------------------
        */

        if (
            $user->google_id
            && $email !== $user->email
        ) {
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

        /*
        |--------------------------------------------------------------------------
        | Send verification email
        |--------------------------------------------------------------------------
        */

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        $message = $emailChanged
            ? 'تم تحديث معلوماتك. أرسلنا رابط تأكيد إلى بريدك الإلكتروني الجديد.'
            : 'تم تحديث معلومات حسابك بنجاح.';

        return back()->with(
            'status',
            $message
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Admin Password
    |--------------------------------------------------------------------------
    */

    public function updatePassword(
        Request $request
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

        if (
            ! Hash::check(
                $validated['current_password'],
                $user->password
            )
        ) {
            return back()
                ->withErrors([
                    'current_password' =>
                        'كلمة المرور الحالية غير صحيحة.',
                ])
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | Change password
        |--------------------------------------------------------------------------
        */

        $user->password = $validated['new_password'];

        /*
        |--------------------------------------------------------------------------
        | Invalidate Remember Me tokens
        |--------------------------------------------------------------------------
        */

        $user->setRememberToken(
            Str::random(60)
        );

        $user->save();

        /*
        |--------------------------------------------------------------------------
        | Regenerate current session
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerate();

        return back()->with(
            'status',
            'تم تغيير كلمة المرور بنجاح.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Admin Logout
    |--------------------------------------------------------------------------
    */

    public function logout(
        Request $request
    ): RedirectResponse {
        $user = $request->user();

        abort_unless(
            $user && $user->hasRole('admin'),
            SymfonyResponse::HTTP_FORBIDDEN,
            'حدث خطأ'
        );

        Auth::logout();

        /*
        |--------------------------------------------------------------------------
        | Destroy the authenticated session
        |--------------------------------------------------------------------------
        */

        $request->session()->invalidate();

        /*
        |--------------------------------------------------------------------------
        | Generate a new CSRF token
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerateToken();

        return redirect('/login')
            ->with(
                'status',
                'تم تسجيل الخروج بنجاح.'
            )
            ->withHeaders([
                'Cache-Control' =>
                    'no-store, no-cache, must-revalidate, max-age=0',

                'Pragma' =>
                    'no-cache',

                'Expires' =>
                    '0',

                'Clear-Site-Data' =>
                    '"cache", "cookies", "storage"',
            ]);
    }
}
