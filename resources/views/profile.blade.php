@extends('layouts.app')

@section('title', 'الملف الشخصي')
@section('content')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush
<div class="profile-page">

    <!-- Page Header -->
    <div class="profile-header">

        <div>

            <span class="header-badge">
                حسابي
            </span>

            <h1 class="profile-header-title">
                مرحباً بك، {{ $user->name }} 👋
            </h1>

            <p>
                إدارة معلومات حسابك ومتابعة طلباتك بسهولة
            </p>

        </div>

        <a href="{{ route('products.index') }}" class="back-home">
            العودة للمتجر
            <span>←</span>
        </a>

    </div>


    <!-- Account Overview -->
    <div class="account-overview">

        <div class="profile-card main-profile-card">

            <div class="profile-info">

                <div class="profile-avatar">
                    {{ mb_substr($user->name, 0, 1) }}
                </div>

                <div>

                    <h2 class="profile-name">
                        {{ $user->name }}
                    </h2>

                    <p>
                        {{ $user->email }}
                    </p>

                    <span>
                        عضو منذ {{ $user->created_at->format('Y') }}
                    </span>

                </div>

            </div>

            <button
                type="button"
                class="edit-profile-btn"
                onclick="editProfile()"
            >
                تعديل المعلومات
            </button>

        </div>


        <div class="stats-grid">

            <a href="{{ route('orders.index') }}" class="stat-card">

                <div class="stat-icon">
                    📦
                </div>

                <div>

                    <strong>
                        {{ $ordersCount }}
                    </strong>

                    <span>
                        طلباتي
                    </span>

                </div>

                <b>
                    ←
                </b>

            </a>


            <a href="{{ route('favorites.index') }}" class="stat-card">

                <div class="stat-icon">
                    ♡
                </div>

                <div>

                    <strong>
                        {{ $favoritesCount }}
                    </strong>

                    <span>
                        المفضلة
                    </span>

                </div>

                <b>
                    ←
                </b>

            </a>

        </div>

    </div>


    <!-- Personal Information -->
    <section class="profile-section">

        <div class="section-heading">

            <div>

                <span>
                    معلومات الحساب
                </span>

                <h2>
                    المعلومات الشخصية
                </h2>

            </div>

        </div>


        <div class="profile-card">

            <form
                id="profileForm"
                action="{{ route('profile.update') }}"
                method="POST"
            >

                @csrf

                @method('PUT')


                <div class="form-grid">

                    <!-- Name -->

                    <div class="form-group">

                        <label for="name">
                            الاسم الكامل
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ $user->name }}"
                            placeholder="أدخل اسمك الكامل"
                            minlength="3"
                            maxlength="100"
                            autocomplete="name"
                            required
                        >

                        <small
                            class="profile-field-error"
                            id="nameError"
                        ></small>

                    </div>


                    <!-- Phone -->

                    <div class="form-group">

                        <label for="phone">
                            رقم الهاتف
                        </label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ $user->phone }}"
                            placeholder="07xxxxxxxxx"
                            autocomplete="tel"
                            required
                        >

                        <small
                            class="profile-field-error"
                            id="phoneError"
                        ></small>

                    </div>


                    <!-- Email -->

                    <div class="form-group full-width">

                        <label for="email">
                            البريد الإلكتروني
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ $user->email }}"
                            placeholder="example@email.com"
                            autocomplete="email"
                            readonly
                        >

                        <small class="readonly-hint">
                            لا يمكن تغيير البريد الإلكتروني من صفحة الحساب
                        </small>

                        <small
                            class="profile-field-error"
                            id="emailError"
                        ></small>

                    </div>

                </div>


                <div class="form-actions">

                    <button
                        type="submit"
                        class="save-btn"
                    >
                        حفظ التغييرات
                    </button>

                </div>

            </form>

        </div>

    </section>


    <!-- Security -->
    <section class="profile-section">

        <div class="section-heading">

            <div>

                <span>
                    الحساب
                </span>

                <h2>
                    الأمان
                </h2>

            </div>

        </div>


        <div class="profile-card security-card">

            <div class="security-info">

                <div class="security-icon">
                    🔐
                </div>

                <div>

                    <h3>
                        كلمة المرور
                    </h3>

                    <p>
                        يمكنك تغيير كلمة المرور الخاصة بحسابك
                    </p>

                </div>

            </div>


            <button
                type="button"
                class="outline-btn"
                onclick="changePassword()"
            >
                تغيير كلمة المرور
            </button>

        </div>

    </section>


    <!-- Quick Links -->
    <section class="profile-section">

        <div class="section-heading">

            <div>

                <span>
                    إدارة الحساب
                </span>

                <h2>
                    الوصول السريع
                </h2>

            </div>

        </div>


        <div class="quick-links">

            <a href="{{ route('orders.index') }}" class="quick-link">

                <div class="quick-icon">
                    📦
                </div>

                <div>

                    <h3>
                        طلباتي
                    </h3>

                    <p>
                        عرض ومتابعة جميع طلباتك
                    </p>

                </div>

                <span>
                    ←
                </span>

            </a>


            <a href="{{ route('favorites.index') }}" class="quick-link">

                <div class="quick-icon favorite-icon">
                    ♡
                </div>

                <div>

                    <h3>
                        المفضلة
                    </h3>

                    <p>
                        المنتجات التي حفظتها
                    </p>

                </div>

                <span>
                    ←
                </span>

            </a>

        </div>

    </section>


    <!-- Logout -->

    <div class="logout-area">

        <form
            id="logoutForm"
            action="{{ route('logout') }}"
            method="POST"
        >

            @csrf

            <button
                type="submit"
                class="logout-btn"
            >
                <span>↪</span>
                تسجيل الخروج
            </button>

        </form>

    </div>

</div>


<!-- =========================
     Success Modal
========================= -->

<div
    class="modal-overlay"
    id="successModal"
>

    <div class="success-modal">

        <div class="success-icon">
            ✓
        </div>

        <h3>
            تم الحفظ بنجاح
        </h3>

        <p>
            تم تحديث معلومات حسابك بنجاح
        </p>

        <button
            type="button"
            onclick="closeModal()"
        >
            حسناً
        </button>

    </div>

</div>


<!-- =========================
     Change Password Modal
========================= -->

<div
    class="modal-overlay password-modal-overlay"
    id="passwordModal"
>

    <div
        class="password-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="passwordModalTitle"
    >

        <div class="password-modal-header">

            <div>

                <span class="password-modal-badge">
                    الأمان
                </span>

                <h3 id="passwordModalTitle">
                    تغيير كلمة المرور
                </h3>

                <p>
                    أدخل كلمة المرور الحالية ثم اختر كلمة مرور جديدة
                </p>

            </div>


            <button
                type="button"
                class="modal-close-btn"
                id="passwordModalClose"
                aria-label="إغلاق"
            >
                ×
            </button>

        </div>


        <!-- Change Password Form -->

        <form
            id="changePasswordForm"
            action="{{ route('profile.password.update') }}"
            method="POST"
        >

            @csrf

            @method('PUT')


            <!-- Current Password -->

            <div class="password-form-group">

                <label for="currentPassword">
                    كلمة المرور الحالية
                </label>

                <div class="password-input-wrapper">

                    <input
                        type="password"
                        id="currentPassword"
                        name="current_password"
                        placeholder="أدخل كلمة المرور الحالية"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        data-target="currentPassword"
                        aria-label="إظهار كلمة المرور"
                    >
                        👁
                    </button>

                </div>

                <small
                    class="password-error"
                    id="currentPasswordError"
                ></small>

            </div>


            <!-- New Password -->

            <div class="password-form-group">

                <label for="newPassword">
                    كلمة المرور الجديدة
                </label>

                <div class="password-input-wrapper">

                    <input
                        type="password"
                        id="newPassword"
                        name="new_password"
                        placeholder="أدخل كلمة المرور الجديدة"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        data-target="newPassword"
                        aria-label="إظهار كلمة المرور"
                    >
                        👁
                    </button>

                </div>

                <small
                    class="password-error"
                    id="newPasswordError"
                ></small>

            </div>


            <!-- Confirm Password -->

            <div class="password-form-group">

                <label for="confirmPassword">
                    إعادة كتابة كلمة المرور الجديدة
                </label>

                <div class="password-input-wrapper">

                    <input
                        type="password"
                        id="confirmPassword"
                        name="new_password_confirmation"
                        placeholder="أعد كتابة كلمة المرور الجديدة"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        data-target="confirmPassword"
                        aria-label="إظهار كلمة المرور"
                    >
                        👁
                    </button>

                </div>

                <small
                    class="password-error"
                    id="confirmPasswordError"
                ></small>

            </div>


            <!-- Forgot Password -->

            <div class="forgot-password-row">

                <a href="{{ route('password.request') }}">
                    نسيت كلمة المرور؟
                </a>

            </div>


            <!-- Password Hint -->

            <div class="password-hint">

                <span>
                    ⓘ
                </span>

                <p>
                    يجب أن تحتوي كلمة المرور على 12 حرفاً أو أكثر،
                    مع حروف كبيرة وصغيرة وأرقام ورمز واحد على الأقل.
                </p>

            </div>


            <!-- Submit -->

            <button
                type="submit"
                class="change-password-submit"
                id="changePasswordSubmit"
            >
                تغيير كلمة المرور
            </button>

        </form>

    </div>

</div>

@endsection
@push('scripts')
    <script src="{{ asset('js/profile.js') }}" defer></script>
@endpush
