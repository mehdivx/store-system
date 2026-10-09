<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to Google.
     */
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')
            ->redirect();
    }

    /**
     * Handle Google's callback.
     */
    public function handleGoogleCallback(
        Request $request
    ): RedirectResponse {
        try {
            $googleUser = Socialite::driver('google')
                ->user();

            $googleId = $googleUser->getId();

            $email = strtolower(
                trim(
                    $googleUser->getEmail() ?? ''
                )
            );

            $name = trim(
                $googleUser->getName() ?? ''
            );

            if (! $googleId || ! $email) {
                return redirect('/login')
                    ->withErrors([
                        'email' =>
                            'تعذر الحصول على بيانات حساب Google المطلوبة.',
                    ]);
            }

            /*
             * Google tells us whether the email address
             * has been verified.
             */
            $googleEmailVerified = (bool) (
                $googleUser->user['verified_email'] ?? false
            );

            $user = DB::transaction(function () use (
                $googleId,
                $email,
                $name,
                $googleEmailVerified
            ) {

                /*
                 * =====================================================
                 * 1. Google account already linked
                 * =====================================================
                 *
                 * If this Google ID is already linked to a user,
                 * log into that exact account.
                 */

                $user = User::where(
                    'google_id',
                    $googleId
                )->first();

                if ($user) {
                    return $user;
                }


                /*
                 * =====================================================
                 * 2. Check existing account by email
                 * =====================================================
                 */

                $user = User::where(
                    'email',
                    $email
                )->first();

                if ($user) {

                    /*
                     * The email belongs to an account that is
                     * already linked to another Google account.
                     *
                     * Never replace the existing Google ID.
                     */

                    if ($user->google_id) {
                        throw new \RuntimeException(
                            'Google account conflict.'
                        );
                    }


                    /*
                     * Existing local account.
                     *
                     * We only link Google when Google confirms
                     * that this email address is verified.
                     */

                    if (! $googleEmailVerified) {
                        throw new \RuntimeException(
                            'Google email is not verified.'
                        );
                    }


                    /*
                     * Link Google to the existing local account.
                     */

                    $user->google_id = $googleId;

                    if (! $user->email_verified_at) {
                        $user->email_verified_at = now();
                    }

                    $user->save();

                    return $user;
                }


                /*
                 * =====================================================
                 * 3. Create a completely new Google account
                 * =====================================================
                 */

                $customerRole = Role::where(
                    'slug',
                    'customer'
                )->firstOrFail();

                $user = User::create([
                    'name' => $name !== ''
                        ? $name
                        : 'مستخدم Google',

                    'email' => $email,

                    'google_id' => $googleId,

                    'phone' => null,

                    /*
                     * Random internal password.
                     *
                     * The user does not know this password.
                     * They can use "Forgot Password" later
                     * if they want to create a normal password.
                     */
                    'password' => bin2hex(
                        random_bytes(32)
                    ),

                    'email_verified_at' =>
                        $googleEmailVerified
                            ? now()
                            : null,
                ]);

                $user->roles()->attach(
                    $customerRole->id
                );

                return $user;
            });


            /*
             * =====================================================
             * 4. Login
             * =====================================================
             */

            Auth::login($user);

            /*
             * Prevent session fixation.
             */

            $request->session()->regenerate();

            return redirect('/')
                ->with(
                    'status',
                    'تم تسجيل الدخول عبر Google بنجاح.'
                );

        } catch (Throwable $e) {

            /*
             * Keep detailed information in server logs only.
             * Never expose the exception message to the user.
             */

            logger()->error(
                'Google OAuth failed',
                [
                    'exception' => get_class($e),
                ]
            );

            report($e);

            return redirect('/login')
                ->withErrors([
                    'email' =>
                        'تعذر تسجيل الدخول عبر Google حاليًا. حاول مرة أخرى.',
                ]);
        }
    }
}