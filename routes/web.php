<?php

use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DiscountController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StoreSettingsController;
use App\Http\Controllers\StoreCategoryController;
use App\Http\Controllers\StoreProductController;
use App\Http\Controllers\StoreOfferController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CheckoutCouponController;
use App\Http\Controllers\StoreAboutController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FaviconController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/


/*
 * Home
 */

Route::get('/', [
    HomeController::class,
    'index',
])->name('home');



Route::get('/favicon.png', [
    FaviconController::class,
    'show',
])->name('favicon');

/*
 * terms privacy
 */
Route::get('/terms', [
    LegalController::class,
    'terms',
])->name('terms');

Route::get('/privacy', [
    LegalController::class,
    'privacy',
])->name('privacy');

/*
 * Products
 */

Route::get('/products', [
    StoreProductController::class,
    'index',
])->name('products.index');

Route::get('/products/{id}', [
    StoreProductController::class,
    'show',
])->name('products.show');


/*
 * Categories
 */

Route::get('/categories', [
    StoreCategoryController::class,
    'index',
])->name('categories.index');


/*
 * Offers
 */

Route::get('/offers', [
    StoreOfferController::class,
    'index',
])->name('offers.index');/*
/*
 * Offers
 */

Route::get('/offers', [
    StoreOfferController::class,
    'index',
])->name('offers.index');

/*
 * about
 */


Route::get('/about', [
    StoreAboutController::class,
    'index',
])->name('about');
/*
|--------------------------------------------------------------------------
| Guest Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    /*
     * Login
     */

    Route::get('/login', [
        LoginController::class,
        'create',
    ])->name('login');

    Route::post('/login', [
        LoginController::class,
        'store',
    ])
        ->middleware('throttle:5,1')
        ->name('login.store');


    /*
     * Register
     */

    Route::get('/register', [
        RegisterController::class,
        'create',
    ])->name('register');

    Route::post('/register', [
        RegisterController::class,
        'store',
    ])
        ->middleware('throttle:3,1')
        ->name('register.store');


    /*
     * Google Authentication
     */

    Route::get('/auth/google', [
        GoogleAuthController::class,
        'redirectToGoogle',
    ])->name('google.redirect');

    Route::get('/auth/google/callback', [
        GoogleAuthController::class,
        'handleGoogleCallback',
    ])->name('google.callback');
});


/*
|--------------------------------------------------------------------------
| Password Reset Routes
|--------------------------------------------------------------------------
*/


/*
 * Forgot Password Page
 */

Route::get('/forgot-password', function () {
    return view('forgot-password');
})->name('password.request');


/*
 * Send Password Reset Link
 */

Route::post('/forgot-password', function (
    Request $request
) {

    $validated = $request->validate([
        'email' => [
            'required',
            'string',
            'email',
            'max:255',
        ],
    ]);

    $email = strtolower(
        trim($validated['email'])
    );

    $status = Password::sendResetLink([
        'email' => $email,
    ]);

    if ($status === Password::RESET_LINK_SENT) {
        return back()->with(
            'status',
            'تم إرسال رابط استرجاع كلمة المرور إلى بريدك الإلكتروني.'
        );
    }

    return back()->withErrors([
        'email' =>
            'تعذر إرسال رابط الاسترجاع. تأكد من البريد الإلكتروني وحاول مرة أخرى.',
    ]);

})
    ->middleware('throttle:3,1')
    ->name('password.email');


/*
 * Reset Password Page
 */

Route::get('/reset-password/{token}', function (
    string $token
) {
    return view('reset-password', [
        'token' => $token,
    ]);
})->name('password.reset');


/*
 * Reset Password
 */

Route::post('/reset-password', function (
    Request $request
) {

    $validated = $request->validate([
        'token' => [
            'required',
            'string',
        ],

        'email' => [
            'required',
            'string',
            'email',
            'max:255',
        ],

        'password' => [
            'required',
            'confirmed',
            PasswordRule::min(12)
                ->mixedCase()
                ->numbers()
                ->symbols(),
        ],
    ]);

    $status = Password::reset(
        [
            'email' => strtolower(
                trim($validated['email'])
            ),

            'password' => $validated['password'],

            'password_confirmation' =>
                $request->input(
                    'password_confirmation'
                ),

            'token' => $validated['token'],
        ],

        function ($user, $password) {

            $user->password = $password;

            $user->setRememberToken(
                Str::random(60)
            );

            $user->save();
        }
    );

    if ($status === Password::PASSWORD_RESET) {
        return redirect()
            ->route('login')
            ->with(
                'status',
                'تم تغيير كلمة المرور بنجاح. يمكنك تسجيل الدخول الآن.'
            );
    }

    return back()->withErrors([
        'email' =>
            'رابط استرجاع كلمة المرور غير صالح أو منتهي الصلاحية.',
    ]);

})
    ->middleware('throttle:5,1')
    ->name('password.update');


/*
|--------------------------------------------------------------------------
| Email Verification Routes
|--------------------------------------------------------------------------
*/


/*
 * Email Verification Notice
 */

Route::get('/email/verify', function () {
    return view('verify-email');
})
    ->middleware('auth')
    ->name('verification.notice');


/*
 * Verify Email
 */

Route::get('/email/verify/{id}/{hash}', function (
    EmailVerificationRequest $request
) {

    $request->fulfill();

    return redirect('/')
        ->with('verified', true);

})
    ->middleware([
        'auth',
        'signed',
    ])
    ->name('verification.verify');


/*
 * Resend Verification Email
 */

Route::post('/email/verification-notification', function (
    Request $request
) {

    $user = $request->user();

    if ($user->hasVerifiedEmail()) {
        return back()->with(
            'status',
            'بريدك الإلكتروني مؤكد مسبقًا.'
        );
    }

    $user->sendEmailVerificationNotification();

    return back()->with(
        'status',
        'تم إرسال رابط تأكيد جديد إلى بريدك الإلكتروني.'
    );

})
    ->middleware([
        'auth',
        'throttle:6,1',
    ])
    ->name('verification.send');


/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'verified',
])->group(function () {

    /*
     * Profile
     */

    Route::get('/profile', [
        ProfileController::class,
        'show',
    ])->name('profile');

    Route::put('/profile', [
        ProfileController::class,
        'update',
    ])
        ->middleware('throttle:10,1')
        ->name('profile.update');

    Route::put('/profile/password', [
        ProfileController::class,
        'updatePassword',
    ])
        ->middleware('throttle:5,1')
        ->name('profile.password.update');


    /*
     * Favorites
     */

    Route::get('/favorites', [
        FavoriteController::class,
        'index',
    ])->name('favorites.index');

    Route::post('/favorites/{product}', [
        FavoriteController::class,
        'store',
    ])
        ->middleware('throttle:30,1')
        ->name('favorites.store');

    Route::delete('/favorites/{product}', [
        FavoriteController::class,
        'destroy',
    ])
        ->middleware('throttle:30,1')
        ->name('favorites.destroy');

    Route::delete('/favorites', [
        FavoriteController::class,
        'clear',
    ])
        ->middleware('throttle:10,1')
        ->name('favorites.clear');


    /*
     * Cart
     */

    Route::get('/cart', [
        CartController::class,
        'index',
    ])->name('cart.index');

    Route::post('/cart/items', [
        CartController::class,
        'store',
    ])
        ->middleware('throttle:30,1')
        ->name('cart.items.store');

    Route::patch('/cart/items/{cartItem}', [
        CartController::class,
        'update',
    ])
        ->middleware('throttle:30,1')
        ->name('cart.items.update');

    Route::delete('/cart/items/{cartItem}', [
        CartController::class,
        'destroy',
    ])
        ->middleware('throttle:30,1')
        ->name('cart.items.destroy');

    Route::delete('/cart', [
        CartController::class,
        'clear',
    ])
        ->middleware('throttle:10,1')
        ->name('cart.clear');


    /*
     * Checkout
     */

    Route::get('/checkout', [
        CheckoutController::class,
        'index',
    ])->name('checkout.index');

    Route::post('/checkout', [
        CheckoutController::class,
        'store',
    ])
        ->middleware('throttle:10,1')
        ->name('checkout.store');


    /*
     * Orders
     *
     * Customer Orders
     */

    Route::get('/orders', [
        OrderController::class,
        'index',
    ])->name('orders.index');

    Route::get('/orders/{order}/success', [
        OrderController::class,
        'success',
    ])->name('orders.success');

    Route::get('/orders/{order}', [
        OrderController::class,
        'show',
    ])->name('orders.show');


    /*
     * Coupon Validation
     */

    Route::post('/checkout/coupon/validate', [
        CheckoutCouponController::class,
        'check',
    ])
        ->middleware('throttle:10,1')
        ->name('checkout.coupon.validate');


    /*
     * User Logout
     */

    Route::post('/logout', function (
        Request $request
    ) {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/')
            ->with(
                'status',
                'تم تسجيل الخروج بنجاح.'
            );

    })->name('logout');
});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| auth     = المستخدم مسجل دخول
| verified = البريد الإلكتروني مؤكد
| admin    = عنده Role باسم admin
|
*/

Route::middleware([
    'auth',
    'verified',
    'admin',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
         * Dashboard
         */

      Route::get('/', [
    DashboardController::class,
    'index',
])->name('admin.dashboard');

        /*
         * Store Settings
         */

        Route::get('/store-settings', [
            StoreSettingsController::class,
            'edit',
        ])->name('store-settings.edit');

        Route::put('/store-settings', [
            StoreSettingsController::class,
            'update',
        ])
            ->middleware('throttle:30,1')
            ->name('store-settings.update');


        /*
         * Categories
         */

        Route::get('/categories', [
            CategoryController::class,
            'index',
        ])->name('categories.index');

        Route::post('/categories', [
            CategoryController::class,
            'store',
        ])
            ->middleware('throttle:30,1')
            ->name('categories.store');

        Route::put('/categories/{category}', [
            CategoryController::class,
            'update',
        ])
            ->middleware('throttle:30,1')
            ->name('categories.update');

        Route::delete('/categories/{category}', [
            CategoryController::class,
            'destroy',
        ])
            ->middleware('throttle:30,1')
            ->name('categories.destroy');

        Route::patch('/categories/{category}/toggle', [
            CategoryController::class,
            'toggle',
        ])
            ->middleware('throttle:30,1')
            ->name('categories.toggle');


        /*
         * Products
         */

        Route::get('/products', [
            ProductController::class,
            'index',
        ])->name('products.index');

        Route::post('/products', [
            ProductController::class,
            'store',
        ])
            ->middleware('throttle:30,1')
            ->name('products.store');

        Route::put('/products/{product}', [
            ProductController::class,
            'update',
        ])
            ->middleware('throttle:30,1')
            ->name('products.update');

        Route::delete('/products/{product}', [
            ProductController::class,
            'destroy',
        ])
            ->middleware('throttle:10,1')
            ->name('products.destroy');

        Route::patch('/products/{product}/toggle', [
            ProductController::class,
            'toggle',
        ])
            ->middleware('throttle:30,1')
            ->name('products.toggle');


        /*
         * Inventory
         */

        Route::get('/inventory', [
            InventoryController::class,
            'index',
        ])->name('inventory.index');

        Route::put('/inventory/{product}', [
            InventoryController::class,
            'update',
        ])
            ->middleware('throttle:30,1')
            ->name('inventory.update');

        Route::patch('/inventory/{product}/adjust', [
            InventoryController::class,
            'adjust',
        ])
            ->middleware('throttle:60,1')
            ->name('inventory.adjust');


        /*
         * Discounts
         */

        Route::get('/discounts', [
            DiscountController::class,
            'index',
        ])->name('discounts.index');

        Route::post('/discounts', [
            DiscountController::class,
            'store',
        ])
            ->middleware('throttle:30,1')
            ->name('discounts.store');

        Route::put('/discounts/{discount}', [
            DiscountController::class,
            'update',
        ])
            ->middleware('throttle:30,1')
            ->name('discounts.update');

        Route::delete('/discounts/{discount}', [
            DiscountController::class,
            'destroy',
        ])
            ->middleware('throttle:10,1')
            ->name('discounts.destroy');

        Route::patch('/discounts/{discount}/toggle', [
            DiscountController::class,
            'toggle',
        ])
            ->middleware('throttle:60,1')
            ->name('discounts.toggle');


        /*
         * Orders
         *
         * Admin Orders
         */

        Route::get('/orders', [
            AdminOrderController::class,
            'index',
        ])->name('orders.index');

        Route::get('/orders/{order}', [
            AdminOrderController::class,
            'show',
        ])
            ->middleware('throttle:60,1')
            ->name('orders.show');

        Route::patch('/orders/{order}/status', [
            AdminOrderController::class,
            'updateStatus',
        ])
            ->middleware('throttle:30,1')
            ->name('orders.status');


        /*
         * Customers
         */

        Route::get('/customers', [
            CustomerController::class,
            'index',
        ])->name('customers.index');

        Route::get('/customers/{customer}', [
            CustomerController::class,
            'show',
        ])
            ->middleware('throttle:60,1')
            ->name('customers.show');


        /*
         * Coupons
         */

        Route::get('/coupons', [
            CouponController::class,
            'index',
        ])->name('coupons.index');

        Route::post('/coupons', [
            CouponController::class,
            'store',
        ])
            ->middleware('throttle:30,1')
            ->name('coupons.store');

        Route::put('/coupons/{coupon}', [
            CouponController::class,
            'update',
        ])
            ->middleware('throttle:30,1')
            ->name('coupons.update');

        Route::patch('/coupons/{coupon}/toggle', [
            CouponController::class,
            'toggle',
        ])
            ->middleware('throttle:30,1')
            ->name('coupons.toggle');

        Route::get('/coupons/{coupon}', [
            CouponController::class,
            'show',
        ])->name('coupons.show');

        Route::delete('/coupons/{coupon}', [
            CouponController::class,
            'destroy',
        ])
            ->middleware('throttle:10,1')
            ->name('coupons.destroy');


        /*
         * Admin Account
         */

        Route::get('/account', [
            AdminAccountController::class,
            'edit',
        ])->name('account');

        Route::put('/account', [
            AdminAccountController::class,
            'update',
        ])
            ->middleware('throttle:10,1')
            ->name('account.update');

        Route::put('/account/password', [
            AdminAccountController::class,
            'updatePassword',
        ])
            ->middleware('throttle:5,1')
            ->name('account.password.update');

        Route::post('/account/logout', [
            AdminAccountController::class,
            'logout',
        ])
            ->middleware('throttle:5,1')
            ->name('account.logout');
    });