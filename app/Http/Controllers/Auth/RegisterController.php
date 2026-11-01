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
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create()
    {
        return view('register');
    }

    public function store(
        Request $request,
        RememberCookieManager $rememberCookieManager
    ): RedirectResponse {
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
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'phone' => [
                'required',
                'string',
                'regex:/^\+9647\d{9}$/',
                'unique:users,phone',
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'terms' => [
                'accepted',
            ],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => $validated['password'],
            ]);

            $customerRole = Role::query()
                ->where('slug', 'customer')
                ->firstOrFail();

            $user->roles()->attach($customerRole->id);

            return $user;
        });

        // تسجيل الدخول دون استخدام Remember Me الافتراضي من Laravel.
        Auth::login($user, false);

        // تجديد معرّف الجلسة بعد إنشاء الحساب.
        $request->session()->regenerate();

        $expiresAt = now()->addDays(30);

        // إنشاء Remember Token جديد وتحديد انتهاء صلاحيته.
        $user->forceFill([
            'remember_token' => Str::random(60),
            'remember_expires_at' => $expiresAt,
            'remember_token_rotated_at' => now(),
        ])->save();

        // إصدار Remember Cookie من خلال الخدمة المخصصة.
        $rememberCookieManager->queue($user);

        // إرسال رسالة تأكيد البريد الإلكتروني.
        $user->sendEmailVerificationNotification();

        return redirect('/')
            ->with(
                'status',
                'تم إنشاء حسابك وتسجيل دخولك بنجاح. أرسلنا رابط تأكيد إلى بريدك الإلكتروني.'
            );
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
