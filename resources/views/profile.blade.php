@extends('layouts.app')
@section('content')

<div class="profile-page">

    <!-- Page Header -->
    <div class="profile-header">
        <div>
            <span class="header-badge">حسابي</span>
            <h1>مرحباً بك، محمد 👋</h1>
            <p>إدارة معلومات حسابك ومتابعة طلباتك بسهولة</p>
        </div>

        <a href="/" class="back-home">
            العودة للمتجر
            <span>←</span>
        </a>
    </div>


    <!-- Account Overview -->
    <div class="account-overview">

        <div class="profile-card main-profile-card">

            <div class="profile-info">

                <div class="profile-avatar">
                    م
                </div>

                <div>
                    <h2>محمد</h2>
                    <p>mohammed@example.com</p>
                    <span>عضو منذ 2026</span>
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

            <a href="/orders" class="stat-card">

                <div class="stat-icon">📦</div>

                <div>
                    <strong>12</strong>
                    <span>طلباتي</span>
                </div>

                <b>←</b>

            </a>


            <a href="/favorites" class="stat-card">

                <div class="stat-icon">♡</div>

                <div>
                    <strong>4</strong>
                    <span>المفضلة</span>
                </div>

                <b>←</b>

            </a>


            <a href="/addresses" class="stat-card">

                <div class="stat-icon">📍</div>

                <div>
                    <strong>2</strong>
                    <span>العناوين</span>
                </div>

                <b>←</b>

            </a>

        </div>

    </div>


    <!-- Personal Information -->
    <section class="profile-section">

        <div class="section-heading">

            <div>
                <span>معلومات الحساب</span>
                <h2>المعلومات الشخصية</h2>
            </div>

        </div>


        <div class="profile-card">

            <form id="profileForm">

                <div class="form-grid">

                    <div class="form-group">

                        <label for="name">
                            الاسم الكامل
                        </label>

                        <input
                            type="text"
                            id="name"
                            value="محمد"
                            placeholder="أدخل اسمك الكامل"
                        >

                    </div>


                    <div class="form-group">

                        <label for="phone">
                            رقم الهاتف
                        </label>

                        <input
                            type="tel"
                            id="phone"
                            value="07700000000"
                            placeholder="07xxxxxxxxx"
                        >

                    </div>


                    <div class="form-group full-width">

                        <label for="email">
                            البريد الإلكتروني
                        </label>

                        <input
                            type="email"
                            id="email"
                            value="mohammed@example.com"
                            placeholder="example@email.com"
                        >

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
                <span>الحساب</span>
                <h2>الأمان</h2>
            </div>

        </div>


        <div class="profile-card security-card">

            <div class="security-info">

                <div class="security-icon">
                    🔐
                </div>

                <div>
                    <h3>كلمة المرور</h3>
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
                <span>إدارة الحساب</span>
                <h2>الوصول السريع</h2>
            </div>

        </div>


        <div class="quick-links">

            <a href="/orders" class="quick-link">

                <div class="quick-icon">
                    📦
                </div>

                <div>
                    <h3>طلباتي</h3>
                    <p>
                        عرض ومتابعة جميع طلباتك
                    </p>
                </div>

                <span>←</span>

            </a>


            <a href="/favorites" class="quick-link">

                <div class="quick-icon favorite-icon">
                    ♡
                </div>

                <div>
                    <h3>المفضلة</h3>
                    <p>
                        المنتجات التي حفظتها
                    </p>
                </div>

                <span>←</span>

            </a>


            <a href="/addresses" class="quick-link">

                <div class="quick-icon">
                    📍
                </div>

                <div>
                    <h3>عناويني</h3>
                    <p>
                        إدارة عناوين التوصيل
                    </p>
                </div>

                <span>←</span>

            </a>

        </div>

    </section>


    <!-- Logout -->
    <div class="logout-area">

        <button
            type="button"
            class="logout-btn"
            onclick="logout()"
        >
            <span>↪</span>
            تسجيل الخروج
        </button>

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

        <!-- Modal Header -->

        <div class="password-modal-header">

            <div>

                <span class="password-modal-badge">
                    الأمان
                </span>

                <h3 id="passwordModalTitle">
                    تغيير كلمة المرور
                </h3>

                <p>
                    حدّث كلمة المرور الخاصة بحسابك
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

        <form id="changePasswordForm">

            <!-- Current Password -->

            <div class="password-form-group">

                <label for="currentPassword">
                    كلمة المرور الحالية
                </label>

                <div class="password-input-wrapper">

                    <input
                        type="password"
                        id="currentPassword"
                        name="currentPassword"
                        placeholder="أدخل كلمة المرور الحالية"
                        autocomplete="current-password"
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
                        name="newPassword"
                        placeholder="أدخل كلمة المرور الجديدة"
                        autocomplete="new-password"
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
                        name="confirmPassword"
                        placeholder="أعد كتابة كلمة المرور الجديدة"
                        autocomplete="new-password"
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

                <span>
                    نسيت كلمة المرور؟
                </span>

                <a href="/forgot-password">
                    استعادة كلمة المرور
                </a>

            </div>


            <!-- Password Hint -->

            <div class="password-hint">

                <span>ⓘ</span>

                <p>
                    يفضل استخدام كلمة مرور قوية تحتوي على 6 أحرف أو أكثر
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


<style>

    * {
        box-sizing: border-box;
    }


    .profile-page {
        max-width: 1180px;
        margin: 0 auto;
        padding: 45px 20px 80px;
        direction: rtl;
    }


    /* Header */

    .profile-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        margin-bottom: 35px;
    }


    .header-badge {
        display: inline-flex;
        padding: 7px 14px;
        border-radius: 50px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 12px;
    }


    .profile-header h1 {
        margin: 0 0 8px;
        color: #111827;
        font-size: 32px;
        font-weight: 800;
    }


    .profile-header p {
        margin: 0;
        color: #6b7280;
        font-size: 15px;
    }


    .back-home {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #4f46e5;
        font-weight: 700;
        white-space: nowrap;
    }


    .back-home span {
        font-size: 20px;
    }


    /* Overview */

    .account-overview {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 20px;
        margin-bottom: 45px;
    }


    .profile-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.04);
    }


    .main-profile-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }


    .profile-info {
        display: flex;
        align-items: center;
        gap: 17px;
    }


    .profile-avatar {
        width: 68px;
        height: 68px;
        border-radius: 20px;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        font-weight: 800;
        flex-shrink: 0;
        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);
    }


    .profile-info h2 {
        margin: 0 0 5px;
        color: #111827;
        font-size: 21px;
    }


    .profile-info p {
        margin: 0 0 5px;
        color: #6b7280;
        font-size: 14px;
        direction: ltr;
        text-align: right;
    }


    .profile-info span {
        color: #9ca3af;
        font-size: 12px;
    }


    .edit-profile-btn {
        border: none;
        background: #eef2ff;
        color: #4f46e5;
        padding: 11px 17px;
        border-radius: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
        white-space: nowrap;
    }


    .edit-profile-btn:hover {
        background: #e0e7ff;
    }


    /* Stats */

    .stats-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
    }


    .stat-card {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px 17px;
        border-radius: 17px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        text-decoration: none;
        color: inherit;
        transition: 0.2s;
    }


    .stat-card:hover {
        transform: translateY(-2px);
        border-color: #c7d2fe;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
    }


    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #f5f7ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }


    .stat-card div:nth-child(2) {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }


    .stat-card strong {
        font-size: 19px;
        color: #111827;
    }


    .stat-card span {
        color: #6b7280;
        font-size: 12px;
    }


    .stat-card b {
        color: #9ca3af;
        font-size: 17px;
    }


    /* Sections */

    .profile-section {
        margin-top: 42px;
    }


    .section-heading {
        margin-bottom: 17px;
    }


    .section-heading span {
        color: #6366f1;
        font-size: 12px;
        font-weight: 800;
    }


    .section-heading h2 {
        margin: 4px 0 0;
        color: #111827;
        font-size: 22px;
        font-weight: 800;
    }


    /* Form */

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }


    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }


    .form-group.full-width {
        grid-column: 1 / -1;
    }


    .form-group label {
        color: #374151;
        font-size: 14px;
        font-weight: 700;
    }


    .form-group input {
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 12px;
        padding: 13px 15px;
        font-size: 14px;
        color: #111827;
        outline: none;
        background: #ffffff;
        transition: 0.2s;
        font-family: inherit;
    }


    .form-group input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }


    .form-actions {
        margin-top: 23px;
        display: flex;
        justify-content: flex-start;
    }


    .save-btn {
        border: none;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: white;
        padding: 13px 25px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
        box-shadow: 0 8px 20px rgba(79, 70, 229, 0.18);
    }


    .save-btn:hover {
        transform: translateY(-1px);
    }


    /* Security */

    .security-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }


    .security-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }


    .security-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #f5f7ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }


    .security-info h3 {
        margin: 0 0 5px;
        color: #111827;
        font-size: 16px;
    }


    .security-info p {
        margin: 0;
        color: #6b7280;
        font-size: 13px;
    }


    .outline-btn {
        border: 1px solid #d1d5db;
        background: white;
        color: #374151;
        padding: 11px 17px;
        border-radius: 11px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: 0.2s;
    }


    .outline-btn:hover {
        border-color: #6366f1;
        color: #4f46e5;
    }


    /* Quick Links */

    .quick-links {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }


    .quick-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 17px;
        text-decoration: none;
        color: inherit;
        transition: 0.2s;
    }


    .quick-link:hover {
        transform: translateY(-2px);
        border-color: #c7d2fe;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
    }


    .quick-icon {
        width: 45px;
        height: 45px;
        border-radius: 13px;
        background: #f5f7ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }


    .favorite-icon {
        color: #ef4444;
        font-size: 25px;
    }


    .quick-link div:nth-child(2) {
        flex: 1;
    }


    .quick-link h3 {
        margin: 0 0 5px;
        color: #111827;
        font-size: 15px;
    }


    .quick-link p {
        margin: 0;
        color: #6b7280;
        font-size: 12px;
        line-height: 1.5;
    }


    .quick-link > span {
        color: #9ca3af;
        font-size: 18px;
    }


    /* Logout */

    .logout-area {
        display: flex;
        justify-content: center;
        margin-top: 45px;
    }


    .logout-btn {
        border: none;
        background: #fff1f2;
        color: #dc2626;
        padding: 12px 24px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }


    .logout-btn:hover {
        background: #ffe4e6;
    }


    .logout-btn span {
        margin-left: 7px;
        font-size: 17px;
    }


    /* =========================
       General Modal
    ========================= */

    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 9999;
    }


    /* Success Modal */

    .success-modal {
        width: 100%;
        max-width: 390px;
        background: white;
        border-radius: 22px;
        padding: 32px 25px;
        text-align: center;
        box-shadow: 0 25px 70px rgba(15, 23, 42, 0.2);
    }


    .success-icon {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #ecfdf5;
        color: #10b981;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        font-size: 25px;
        font-weight: 800;
    }


    .success-modal h3 {
        margin: 0 0 8px;
        color: #111827;
        font-size: 20px;
    }


    .success-modal p {
        margin: 0 0 22px;
        color: #6b7280;
        font-size: 14px;
    }


    .success-modal button {
        border: none;
        background: #4f46e5;
        color: white;
        padding: 11px 30px;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
    }


    /* =========================
       Change Password Modal
    ========================= */

    .password-modal {
        width: 100%;
        max-width: 500px;
        background: #ffffff;
        border-radius: 22px;
        padding: 27px;
        box-shadow: 0 25px 70px rgba(15, 23, 42, 0.22);
        direction: rtl;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
    }


    .password-modal-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 25px;
    }


    .password-modal-badge {
        display: inline-flex;
        padding: 5px 10px;
        border-radius: 50px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 9px;
    }


    .password-modal-header h3 {
        margin: 0 0 6px;
        color: #111827;
        font-size: 21px;
        font-weight: 800;
    }


    .password-modal-header p {
        margin: 0;
        color: #6b7280;
        font-size: 13px;
    }


    .modal-close-btn {
        width: 36px;
        height: 36px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        color: #6b7280;
        border-radius: 10px;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: .2s;
    }


    .modal-close-btn:hover {
        background: #f8fafc;
        color: #111827;
        border-color: #cbd5e1;
    }


    .password-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 18px;
    }


    .password-form-group label {
        color: #374151;
        font-size: 13px;
        font-weight: 800;
    }


    .password-input-wrapper {
        position: relative;
    }


    .password-input-wrapper input {
        width: 100%;
        height: 48px;
        border: 1px solid #d1d5db;
        border-radius: 11px;
        background: #ffffff;
        color: #111827;
        font-size: 14px;
        font-family: inherit;
        padding: 0 15px 0 48px;
        outline: none;
        transition: .2s;
        direction: rtl;
    }


    .password-input-wrapper input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, .10);
    }


    .password-input-wrapper input.input-error {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, .08);
    }


    .password-toggle {
        position: absolute;
        left: 7px;
        top: 50%;
        transform: translateY(-50%);
        width: 35px;
        height: 35px;
        border: 0;
        background: transparent;
        color: #9ca3af;
        cursor: pointer;
        border-radius: 8px;
        font-size: 16px;
    }


    .password-toggle:hover {
        background: #f8fafc;
        color: #4b5563;
    }


    .password-error {
        min-height: 15px;
        color: #dc2626;
        font-size: 11px;
        font-weight: 600;
    }


    .forgot-password-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin: 2px 0 17px;
        font-size: 12px;
    }


    .forgot-password-row span {
        color: #6b7280;
    }


    .forgot-password-row a {
        color: #4f46e5;
        font-weight: 800;
        text-decoration: none;
    }


    .forgot-password-row a:hover {
        text-decoration: underline;
    }


    .password-hint {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 12px 13px;
        border-radius: 11px;
        background: #f8fafc;
        border: 1px solid #eef2f7;
        margin-bottom: 18px;
    }


    .password-hint > span {
        color: #6366f1;
        font-size: 14px;
        line-height: 1.5;
    }


    .password-hint p {
        margin: 0;
        color: #64748b;
        font-size: 11px;
        line-height: 1.7;
    }


    .change-password-submit {
        width: 100%;
        height: 48px;
        border: 0;
        border-radius: 11px;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: #ffffff;
        font-size: 14px;
        font-weight: 800;
        font-family: inherit;
        cursor: pointer;
        transition: .2s;
        box-shadow: 0 8px 20px rgba(79, 70, 229, .17);
    }


    .change-password-submit:hover {
        transform: translateY(-1px);
    }


    .change-password-submit:disabled {
        opacity: .7;
        cursor: wait;
        transform: none;
    }


    /* Responsive */

    @media (max-width: 900px) {

        .account-overview {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .quick-links {
            grid-template-columns: 1fr;
        }

    }


    @media (max-width: 650px) {

        .profile-page {
            padding: 30px 15px 60px;
        }


        .profile-header {
            align-items: flex-start;
            flex-direction: column;
        }


        .profile-header h1 {
            font-size: 26px;
        }


        .back-home {
            font-size: 14px;
        }


        .main-profile-card {
            align-items: flex-start;
            flex-direction: column;
        }


        .stats-grid {
            grid-template-columns: 1fr;
        }


        .form-grid {
            grid-template-columns: 1fr;
        }


        .form-group.full-width {
            grid-column: auto;
        }


        .security-card {
            align-items: flex-start;
            flex-direction: column;
        }


        .quick-link {
            padding: 17px;
        }


        .password-modal {
            padding: 22px 18px;
            border-radius: 18px;
        }


        .password-modal-header h3 {
            font-size: 19px;
        }

    }

</style>


<script>

    /* =========================
       Profile Information
    ========================= */

    const profileForm = document.getElementById('profileForm');
    const successModal = document.getElementById('successModal');


    profileForm.addEventListener('submit', function(event) {

        event.preventDefault();

        const button = this.querySelector('.save-btn');

        button.disabled = true;
        button.textContent = 'جاري الحفظ...';

        setTimeout(function() {

            button.disabled = false;
            button.textContent = 'حفظ التغييرات';

            successModal.style.display = 'flex';

        }, 700);

    });


    function editProfile() {

        const nameInput = document.getElementById('name');

        nameInput.focus();

        nameInput.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

    }


    /* =========================
       Change Password Modal
    ========================= */

    const passwordModal =
        document.getElementById('passwordModal');

    const passwordModalClose =
        document.getElementById('passwordModalClose');

    const changePasswordForm =
        document.getElementById('changePasswordForm');


    function changePassword() {

        clearPasswordErrors();

        changePasswordForm.reset();

        passwordModal.style.display = 'flex';

        setTimeout(function() {

            document.getElementById('currentPassword').focus();

        }, 100);

    }


    /* Only X closes the password modal */

    passwordModalClose.addEventListener('click', function() {

        passwordModal.style.display = 'none';

        clearPasswordErrors();

    });


    /* Prevent closing by clicking outside */

    passwordModal.addEventListener('click', function(event) {

        if (event.target === passwordModal) {

            event.stopPropagation();

        }

    });


    /* Prevent ESC from closing modal */

    document.addEventListener('keydown', function(event) {

        if (
            event.key === 'Escape' &&
            passwordModal.style.display === 'flex'
        ) {

            event.preventDefault();
            event.stopPropagation();

        }

    });


    /* =========================
       Password Visibility
    ========================= */

    document.querySelectorAll('.password-toggle').forEach(function(button) {

        button.addEventListener('click', function() {

            const targetId = this.dataset.target;
            const input = document.getElementById(targetId);

            if (input.type === 'password') {

                input.type = 'text';
                this.textContent = '🙈';

            } else {

                input.type = 'password';
                this.textContent = '👁';

            }

        });

    });


    /* =========================
       Password Validation
    ========================= */

    function clearPasswordErrors() {

        const errors = document.querySelectorAll('.password-error');
        const inputs = document.querySelectorAll(
            '#changePasswordForm input'
        );

        errors.forEach(function(error) {
            error.textContent = '';
        });

        inputs.forEach(function(input) {
            input.classList.remove('input-error');
        });

    }


    function showPasswordError(inputId, errorId, message) {

        const input = document.getElementById(inputId);
        const error = document.getElementById(errorId);

        input.classList.add('input-error');
        error.textContent = message;

    }


    changePasswordForm.addEventListener('submit', function(event) {

        event.preventDefault();

        clearPasswordErrors();

        const currentPassword =
            document.getElementById('currentPassword').value.trim();

        const newPassword =
            document.getElementById('newPassword').value;

        const confirmPassword =
            document.getElementById('confirmPassword').value;


        let valid = true;


        /* Current password */

        if (!currentPassword) {

            showPasswordError(
                'currentPassword',
                'currentPasswordError',
                'يرجى كتابة كلمة المرور الحالية'
            );

            valid = false;

        }


        /* New password */

        if (!newPassword) {

            showPasswordError(
                'newPassword',
                'newPasswordError',
                'يرجى كتابة كلمة المرور الجديدة'
            );

            valid = false;

        } else if (newPassword.length < 6) {

            showPasswordError(
                'newPassword',
                'newPasswordError',
                'كلمة المرور يجب أن تحتوي على 6 أحرف على الأقل'
            );

            valid = false;

        }


        /* Confirm password */

        if (!confirmPassword) {

            showPasswordError(
                'confirmPassword',
                'confirmPasswordError',
                'يرجى إعادة كتابة كلمة المرور الجديدة'
            );

            valid = false;

        } else if (newPassword !== confirmPassword) {

            showPasswordError(
                'confirmPassword',
                'confirmPasswordError',
                'كلمتا المرور غير متطابقتين'
            );

            valid = false;

        }


        if (!valid) {
            return;
        }


        /* Frontend demo */

        const submitButton =
            document.getElementById('changePasswordSubmit');

        submitButton.disabled = true;
        submitButton.textContent = 'جاري تغيير كلمة المرور...';


        setTimeout(function() {

            submitButton.disabled = false;
            submitButton.textContent = 'تغيير كلمة المرور';

            passwordModal.style.display = 'none';

            changePasswordForm.reset();

            showPasswordSuccess();

        }, 900);

    });


    /* =========================
       Password Success
    ========================= */

    function showPasswordSuccess() {

        successModal.style.display = 'flex';

        successModal.querySelector('h3').textContent =
            'تم تغيير كلمة المرور';

        successModal.querySelector('p').textContent =
            'تم تغيير كلمة المرور بنجاح';

    }


    /* =========================
       General Success Modal
    ========================= */

    function closeModal() {

        successModal.style.display = 'none';

    }


    successModal.addEventListener('click', function(event) {

        if (event.target === this) {

            closeModal();

        }

    });


    /* =========================
       Logout
    ========================= */

    function logout() {

        const confirmed =
            confirm('هل تريد تسجيل الخروج من حسابك؟');

        if (confirmed) {

            alert('تم تسجيل الخروج');

            window.location.href = '/';

        }

    }

</script>

@endsection