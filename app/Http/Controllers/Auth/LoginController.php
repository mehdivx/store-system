<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\RememberCookieManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create()
    {
        return view('login');
    }

    public function store(
        Request $request,
        RememberCookieManager $rememberCookieManager
    ): RedirectResponse {
        $validated = $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
            'password' => [
                'required',
                'string',
            ],
        ]);

        $email = strtolower(trim($validated['email']));

        if (! Auth::attempt([
            'email' => $email,
            'password' => $validated['password'],
        ], false)) {
            throw ValidationException::withMessages([
                'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
            ]);
        }

        // تجديد معرّف الجلسة بعد نجاح تسجيل الدخول.
        $request->session()->regenerate();

        $user = Auth::user();

        $expiresAt = now()->addDays(30);

        // إنشاء Remember Token جديد وتحديد انتهاء صلاحيته.
        $user->forceFill([
            'remember_token' => Str::random(60),
            'remember_expires_at' => $expiresAt,
            'remember_token_rotated_at' => now(),
        ])->save();

        // إصدار Remember Cookie من خلال الخدمة المخصصة.
        $rememberCookieManager->queue($user);

        return redirect('/')
            ->with('status', 'تم تسجيل الدخول بنجاح.');
    }
}
