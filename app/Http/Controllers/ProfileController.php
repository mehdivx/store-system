<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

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
                'regex:/^(07\d{9}|009647\d{9}|\+9647\d{9})$/',
                Rule::unique('users', 'phone')
                    ->ignore($user->id),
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
        $phone = trim($validated['phone']);
        $email = strtolower(trim($validated['email']));

        /*
        |--------------------------------------------------------------------------
        | Google accounts
        |--------------------------------------------------------------------------
        |
        | البريد المرتبط بحساب Google لا يمكن تغييره
        | من صفحة الملف الشخصي.
        |
        */
        if (
            $user->google_id
            && $email !== $user->email
        ) {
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

        /*
        |--------------------------------------------------------------------------
        | Email verification
        |--------------------------------------------------------------------------
        |
        | إذا المستخدم العادي غيّر بريده:
        | - نلغي حالة التحقق القديمة.
        | - نرسل رابط تحقق للبريد الجديد.
        |
        */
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
                    'initial' => mb_substr(
                        $user->name,
                        0,
                        1
                    ),
                ],
            ]);
        }

        return redirect()
            ->route('profile')
            ->with('status', $message);
    }

    public function updatePassword(
        Request $request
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

        /*
        |--------------------------------------------------------------------------
        | Verify current password
        |--------------------------------------------------------------------------
        */

        if (
            ! Hash::check(
                $validated['current_password'],
                $user->password
            )
        ) {
            return response()->json([
                'message' =>
                    'كلمة المرور الحالية غير صحيحة.',

                'errors' => [
                    'current_password' => [
                        'كلمة المرور الحالية غير صحيحة.',
                    ],
                ],
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Update password
        |--------------------------------------------------------------------------
        */

        $user->password = $validated['new_password'];

        $user->save();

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

    public function logout(
        Request $request
    ): RedirectResponse {
        auth()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/')
            ->with(
                'status',
                'تم تسجيل الخروج بنجاح.'
            );
    }
}