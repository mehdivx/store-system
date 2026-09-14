@extends('admin.layout')

@section('title', 'حسابي')
@section('page-title', 'حسابي')
@section('page-description', 'إدارة معلومات حسابك وكلمة المرور')

@section('styles')
<style>
    .account-page {
        max-width: 1000px;
        margin: 0 auto;
    }

    .account-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .account-card {
        background: #fff;
        border: 1px solid #e9e9e9;
        border-radius: 16px;
        padding: 24px;
    }

    .account-card.full {
        grid-column: 1 / -1;
    }

    .card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
    }

    .card-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #f3f3f3;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .card-header h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: #171717;
    }

    .card-header p {
        margin: 5px 0 0;
        font-size: 12px;
        color: #777;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #333;
    }

    .form-input {
        width: 100%;
        height: 44px;
        padding: 0 13px;
        border: 1px solid #ddd;
        border-radius: 10px;
        outline: none;
        background: #fff;
        color: #222;
        font-family: inherit;
        font-size: 13px;
        transition: .2s;
        box-sizing: border-box;
    }

    .form-input:focus {
        border-color: #171717;
        box-shadow: 0 0 0 3px rgba(23, 23, 23, .06);
    }

    .password-wrap {
        position: relative;
    }

    .password-wrap .form-input {
        padding-left: 45px;
    }

    .password-toggle {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        width: 30px;
        height: 30px;
        border: 0;
        background: transparent;
        cursor: pointer;
        color: #777;
        font-size: 15px;
        border-radius: 7px;
    }

    .password-toggle:hover {
        background: #f5f5f5;
    }

    .form-hint {
        margin-top: 7px;
        font-size: 11px;
        color: #888;
    }

    .card-footer {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: flex-end;
    }

    .save-btn {
        height: 40px;
        padding: 0 20px;
        border: 0;
        border-radius: 9px;
        background: #171717;
        color: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .save-btn:hover {
        opacity: .9;
    }

    .save-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .logout-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .logout-info {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .logout-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #fff1f1;
        color: #d33;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .logout-info h3 {
        margin: 0;
        font-size: 14px;
        color: #222;
    }

    .logout-info p {
        margin: 5px 0 0;
        font-size: 11px;
        color: #888;
    }

    .logout-btn {
        height: 40px;
        padding: 0 18px;
        border: 1px solid #e2caca;
        border-radius: 9px;
        background: #fff;
        color: #c62828;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
        flex-shrink: 0;
    }

    .logout-btn:hover {
        background: #fff5f5;
    }

    .account-summary {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }

    .avatar {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #171717;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .summary-info h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
        color: #171717;
    }

    .summary-info p {
        margin: 5px 0 0;
        font-size: 11px;
        color: #888;
    }

    .toast {
        position: fixed;
        left: 24px;
        bottom: 24px;
        z-index: 10000;
        background: #171717;
        color: #fff;
        padding: 13px 18px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 10px 30px rgba(0,0,0,.18);
        opacity: 0;
        transform: translateY(15px);
        pointer-events: none;
        transition: .25s;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    .toast.error {
        background: #c62828;
    }

    @media (max-width: 800px) {
        .account-grid {
            grid-template-columns: 1fr;
        }

        .account-card.full {
            grid-column: auto;
        }
    }

    @media (max-width: 600px) {
        .account-card {
            padding: 18px;
            border-radius: 13px;
        }

        .logout-card {
            align-items: flex-start;
            flex-direction: column;
        }

        .logout-btn {
            width: 100%;
        }

        .card-footer {
            justify-content: stretch;
        }

        .save-btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

<div class="account-page">

    <div class="account-grid">

        {{-- معلومات الحساب --}}
        <div class="account-card">

            <div class="card-header">
                <div class="card-icon">👤</div>

                <div>
                    <h2>معلومات الحساب</h2>
                    <p>تعديل معلومات حساب صاحب المتجر</p>
                </div>
            </div>

            <div class="account-summary">
                <div class="avatar">م</div>

                <div class="summary-info">
                    <h3 id="summaryName">مدير المتجر</h3>
                    <p id="summaryEmail">admin@example.com</p>
                </div>
            </div>

            <form id="accountForm">

                <div class="form-group">
                    <label class="form-label" for="name">
                        الاسم
                    </label>

                    <input
                        type="text"
                        id="name"
                        class="form-input"
                        value="مدير المتجر"
                        autocomplete="name"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">
                        البريد الإلكتروني
                    </label>

                    <input
                        type="email"
                        id="email"
                        class="form-input"
                        value="admin@example.com"
                        autocomplete="email"
                    >
                </div>

                <div class="card-footer">
                    <button type="submit" class="save-btn" id="accountSaveBtn">
                        حفظ التغييرات
                    </button>
                </div>

            </form>

        </div>


        {{-- تغيير كلمة المرور --}}
        <div class="account-card">

            <div class="card-header">
                <div class="card-icon">🔒</div>

                <div>
                    <h2>تغيير كلمة المرور</h2>
                    <p>تحديث كلمة المرور الخاصة بالحساب</p>
                </div>
            </div>

            <form id="passwordForm">

                <div class="form-group">
                    <label class="form-label" for="currentPassword">
                        كلمة المرور الحالية
                    </label>

                    <div class="password-wrap">

                        <input
                            type="password"
                            id="currentPassword"
                            class="form-input"
                            autocomplete="current-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('currentPassword', this)"
                            aria-label="إظهار كلمة المرور"
                        >
                            👁
                        </button>

                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="newPassword">
                        كلمة المرور الجديدة
                    </label>

                    <div class="password-wrap">

                        <input
                            type="password"
                            id="newPassword"
                            class="form-input"
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('newPassword', this)"
                            aria-label="إظهار كلمة المرور"
                        >
                            👁
                        </button>

                    </div>

                    <div class="form-hint">
                        يجب أن تحتوي كلمة المرور على 6 أحرف على الأقل
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirmPassword">
                        تأكيد كلمة المرور الجديدة
                    </label>

                    <div class="password-wrap">

                        <input
                            type="password"
                            id="confirmPassword"
                            class="form-input"
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('confirmPassword', this)"
                            aria-label="إظهار كلمة المرور"
                        >
                            👁
                        </button>

                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="save-btn" id="passwordSaveBtn">
                        تحديث كلمة المرور
                    </button>
                </div>

            </form>

        </div>


        {{-- تسجيل الخروج --}}
        <div class="account-card full">

            <div class="logout-card">

                <div class="logout-info">

                    <div class="logout-icon">↪</div>

                    <div>
                        <h3>تسجيل الخروج</h3>
                        <p>
                            تسجيل الخروج من لوحة تحكم المتجر على هذا الجهاز
                        </p>
                    </div>

                </div>

                <button
                    type="button"
                    class="logout-btn"
                    id="logoutBtn"
                >
                    تسجيل الخروج
                </button>

            </div>

        </div>

    </div>

</div>

<div class="toast" id="toast"></div>

@endsection


@section('scripts')
<script>

    const toast = document.getElementById('toast');

    function showToast(message, type = 'success') {

        toast.textContent = message;

        toast.classList.remove('error');
        toast.classList.add('show');

        if (type === 'error') {
            toast.classList.add('error');
        }

        setTimeout(() => {
            toast.classList.remove('show');
        }, 2500);
    }


    // إظهار وإخفاء كلمة المرور
    function togglePassword(inputId, button) {

        const input = document.getElementById(inputId);

        if (input.type === 'password') {

            input.type = 'text';
            button.textContent = '🙈';

        } else {

            input.type = 'password';
            button.textContent = '👁';

        }
    }


    // معلومات الحساب
    document.getElementById('accountForm').addEventListener('submit', function (e) {

        e.preventDefault();

        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const button = document.getElementById('accountSaveBtn');

        if (!name) {
            showToast('يرجى إدخال الاسم', 'error');
            return;
        }

        if (!email) {
            showToast('يرجى إدخال البريد الإلكتروني', 'error');
            return;
        }

        button.disabled = true;
        button.textContent = 'جاري الحفظ...';

        setTimeout(() => {

            document.getElementById('summaryName').textContent = name;
            document.getElementById('summaryEmail').textContent = email;

            button.disabled = false;
            button.textContent = 'حفظ التغييرات';

            showToast('تم حفظ معلومات الحساب بنجاح');

        }, 700);

    });


    // تغيير كلمة المرور
    document.getElementById('passwordForm').addEventListener('submit', function (e) {

        e.preventDefault();

        const currentPassword =
            document.getElementById('currentPassword').value;

        const newPassword =
            document.getElementById('newPassword').value;

        const confirmPassword =
            document.getElementById('confirmPassword').value;

        const button = document.getElementById('passwordSaveBtn');


        if (!currentPassword) {
            showToast('يرجى إدخال كلمة المرور الحالية', 'error');
            return;
        }

        if (!newPassword) {
            showToast('يرجى إدخال كلمة المرور الجديدة', 'error');
            return;
        }

        if (newPassword.length < 6) {
            showToast('كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل', 'error');
            return;
        }

        if (newPassword !== confirmPassword) {
            showToast('تأكيد كلمة المرور غير مطابق', 'error');
            return;
        }


        button.disabled = true;
        button.textContent = 'جاري التحديث...';


        setTimeout(() => {

            button.disabled = false;
            button.textContent = 'تحديث كلمة المرور';

            document.getElementById('passwordForm').reset();

            showToast('تم تحديث كلمة المرور بنجاح');

        }, 700);

    });


    // تسجيل الخروج
    document.getElementById('logoutBtn').addEventListener('click', function () {

        showToast('تم تسجيل الخروج بنجاح');

        setTimeout(() => {

            // Frontend فقط
            window.location.href = '/admin';

        }, 1000);

    });

</script>
@endsection