<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create()
    {
        return view('register');
    }

    public function store(Request $request): RedirectResponse
    {
        // توحيد البيانات قبل الـ validation
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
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
                'name' => trim($validated['name']),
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

        Auth::login($user);

        $request->session()->regenerate();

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

        // 07XXXXXXXXX → +9647XXXXXXXXX
        if (str_starts_with($phone, '07')) {
            return '+964' . substr($phone, 1);
        }

        // 009647XXXXXXXXX → +9647XXXXXXXXX
        if (str_starts_with($phone, '00964')) {
            return '+964' . substr($phone, 5);
        }

        // +9647XXXXXXXXX
        return $phone;
    }
}
