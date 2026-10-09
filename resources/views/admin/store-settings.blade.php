@extends('admin.layout')

@section('title', 'إعدادات المتجر')

@section('page-title', 'إعدادات المتجر')

@section('page-description', 'إدارة معلومات المتجر وإعدادات التشغيل')

@section('styles')

<style>

    .settings-wrapper {
        max-width: 1000px;
        margin: auto;
    }

    .settings-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .settings-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #e5e7eb;
    }

    .settings-card-header h2 {
        font-size: 17px;
        color: #111827;
    }

    .settings-card-header p {
        margin-top: 6px;
        color: #6b7280;
        font-size: 12px;
    }

    .settings-card-body {
        padding: 22px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-label {
        font-size: 13px;
        font-weight: 700;
        color: #374151;
    }

    .form-label span {
        color: #9ca3af;
        font-weight: 400;
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        padding: 12px 13px;
        background: #fff;
        color: #111827;
        font-size: 13px;
        outline: none;
        transition: 0.2s;
        font-family: inherit;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.08);
    }

    .form-textarea {
        min-height: 110px;
        resize: vertical;
        line-height: 1.8;
    }

    .legal-textarea {
        min-height: 260px;
    }

    .logo-upload {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .logo-preview {
        width: 86px;
        height: 86px;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        background: #f9fafb;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }

    .logo-preview img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: none;
    }

    .logo-placeholder {
        font-size: 30px;
        font-weight: 800;
        color: #374151;
    }

    .upload-area {
        flex: 1;
    }

    .upload-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 15px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        background: #fff;
        color: #374151;
        cursor: pointer;
        font-size: 12px;
        font-weight: 700;
    }

    .upload-button:hover {
        background: #f9fafb;
    }

    .upload-note {
        margin-top: 7px;
        color: #9ca3af;
        font-size: 11px;
    }

    .toggle-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 15px 0;
        border-bottom: 1px solid #f0f1f3;
    }

    .toggle-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .toggle-info h3 {
        font-size: 13px;
        color: #111827;
    }

    .toggle-info p {
        margin-top: 5px;
        color: #6b7280;
        font-size: 11px;
        line-height: 1.7;
    }

    .switch {
        position: relative;
        width: 48px;
        height: 27px;
        flex-shrink: 0;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        inset: 0;
        cursor: pointer;
        background: #d1d5db;
        border-radius: 99px;
        transition: 0.2s;
    }

    .slider::before {
        content: "";
        position: absolute;
        width: 21px;
        height: 21px;
        right: 3px;
        top: 3px;
        background: #fff;
        border-radius: 50%;
        transition: 0.2s;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
    }

    .switch input:checked + .slider {
        background: #2563eb;
    }

    .switch input:checked + .slider::before {
        transform: translateX(-21px);
    }

    .settings-actions {
        display: flex;
        justify-content: flex-start;
        gap: 10px;
        margin-top: 22px;
    }

    .button {
        border: 0;
        border-radius: 10px;
        padding: 12px 20px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .button-primary {
        background: #2563eb;
        color: #fff;
    }

    .button-primary:hover {
        background: #1d4ed8;
    }

    .button-primary:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    .button-secondary {
        background: #f3f4f6;
        color: #374151;
    }

    .button-secondary:hover {
        background: #e5e7eb;
    }


    /* =========================================================
       SAVE TOAST
    ========================================================== */

    .save-toast {
        position: fixed;
        left: 28px;
        bottom: 28px;
        width: min(390px, calc(100vw - 40px));
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 13px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px);
        transition:
            opacity 0.25s ease,
            transform 0.25s ease,
            visibility 0.25s ease;
    }

    .save-toast.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .save-toast-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 12px;
        background: #ecfdf5;
        color: #16a34a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        font-weight: 800;
    }

    .save-toast.error .save-toast-icon {
        background: #fef2f2;
        color: #dc2626;
    }

    .save-toast-content {
        flex: 1;
        min-width: 0;
    }

    .save-toast-title {
        color: #111827;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .save-toast-message {
        color: #6b7280;
        font-size: 12px;
        line-height: 1.6;
    }

    .save-toast-close {
        width: 28px;
        height: 28px;
        border: 0;
        background: transparent;
        color: #9ca3af;
        cursor: pointer;
        border-radius: 7px;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .save-toast-close:hover {
        background: #f3f4f6;
        color: #374151;
    }

    @media (max-width: 700px) {

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .settings-card-body {
            padding: 17px;
        }

        .logo-upload {
            align-items: flex-start;
        }
    }

    @media (max-width: 600px) {

        .save-toast {
            left: 20px;
            bottom: 20px;
            width: calc(100vw - 40px);
        }
    }

</style>

@endsection


@section('content')

<div class="settings-wrapper">

    <form
        id="settingsForm"
        method="POST"
        action="{{ route('admin.store-settings.update') }}"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')


        {{-- =========================================================
             STORE INFORMATION
        ========================================================== --}}

        <div class="settings-card">

            <div class="settings-card-header">

                <h2>
                    معلومات المتجر
                </h2>

                <p>
                    المعلومات الأساسية التي تظهر للعملاء في المتجر
                </p>

            </div>


            <div class="settings-card-body">

                <div class="form-grid">

                    <div class="form-group">

                        <label
                            class="form-label"
                            for="storeName"
                        >
                            اسم المتجر
                        </label>

                        <input
                            type="text"
                            class="form-input"
                            id="storeName"
                            name="name"
                            value="{{ old('name', $store->name) }}"
                            placeholder="مثال: متجرنا"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="siteName"
                        >
                            اسم الموقع
                            <span>
                                يظهر في تبويب المتصفح
                            </span>
                        </label>

                        <input
                            type="text"
                            class="form-input"
                            id="siteName"
                            name="site_name"
                            value="{{ old('site_name', $store->site_name) }}"
                            placeholder="اسم الموقع"
                        >

                    </div>


                    <div class="form-group full">

                        <label
                            class="form-label"
                            for="storeDescription"
                        >
                            وصف المتجر
                        </label>

                        <textarea
                            class="form-textarea"
                            id="storeDescription"
                            name="description"
                            placeholder="اكتب وصفًا مختصرًا عن المتجر"
                        >{{ old('description', $store->description) }}</textarea>

                    </div>


                    <div class="form-group full">

                        <label class="form-label">
                            شعار المتجر
                        </label>

                        <div class="logo-upload">

                            <div class="logo-preview">

                                @if ($store->logo_path)

                                    <img
                                        id="logoPreview"
                                        src="{{ asset('storage/' . $store->logo_path) }}"
                                        alt="شعار المتجر"
                                        style="display: block;"
                                    >

                                    <div
                                        class="logo-placeholder"
                                        id="logoPlaceholder"
                                        style="display: none;"
                                    >
                                        {{ mb_substr($store->name, 0, 1) }}
                                    </div>

                                @else

                                    <img
                                        id="logoPreview"
                                        alt="شعار المتجر"
                                    >

                                    <div
                                        class="logo-placeholder"
                                        id="logoPlaceholder"
                                    >
                                        {{ mb_substr($store->name, 0, 1) }}
                                    </div>

                                @endif

                            </div>


                            <div class="upload-area">

                                <label class="upload-button">

                                    اختيار الشعار

                                    <input
                                        type="file"
                                        id="logoInput"
                                        name="logo"
                                        accept="image/jpeg,image/png,image/webp"
                                        hidden
                                    >

                                </label>

                                <div class="upload-note">
                                    JPG أو PNG أو WebP — بحد أقصى 2 ميجابايت
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =========================================================
             CONTACT INFORMATION
        ========================================================== --}}

        <div class="settings-card">

            <div class="settings-card-header">

                <h2>
                    معلومات التواصل
                </h2>

                <p>
                    معلومات التواصل التي يمكن للعملاء استخدامها
                </p>

            </div>


            <div class="settings-card-body">

                <div class="form-grid">

                    <div class="form-group">

                        <label
                            class="form-label"
                            for="phone"
                        >
                            رقم الهاتف
                        </label>

                        <input
                            type="tel"
                            class="form-input"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $store->phone) }}"
                            placeholder="07xxxxxxxxx"
                        >

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="whatsapp"
                        >
                            WhatsApp
                        </label>

                        <input
                            type="tel"
                            class="form-input"
                            id="whatsapp"
                            name="whatsapp"
                            value="{{ old('whatsapp', $store->whatsapp) }}"
                            placeholder="07xxxxxxxxx"
                        >

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="email"
                        >
                            البريد الإلكتروني
                        </label>

                        <input
                            type="email"
                            class="form-input"
                            id="email"
                            name="email"
                            value="{{ old('email', $store->email) }}"
                            placeholder="example@email.com"
                        >

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="address"
                        >
                            العنوان
                        </label>

                        <input
                            type="text"
                            class="form-input"
                            id="address"
                            name="address"
                            value="{{ old('address', $store->address) }}"
                            placeholder="عنوان المتجر"
                        >

                    </div>

                </div>

            </div>

        </div>


        {{-- =========================================================
             SOCIAL MEDIA
        ========================================================== --}}

        <div class="settings-card">

            <div class="settings-card-header">

                <h2>
                    حسابات التواصل الاجتماعي
                </h2>

                <p>
                    أضف روابط حسابات المتجر التي ستظهر للعملاء
                </p>

            </div>


            <div class="settings-card-body">

                <div class="form-grid">

                    <div class="form-group">

                        <label
                            class="form-label"
                            for="instagramUrl"
                        >
                            Instagram
                        </label>

                        <input
                            type="url"
                            class="form-input"
                            id="instagramUrl"
                            name="instagram_url"
                            value="{{ old('instagram_url', $store->instagram_url) }}"
                            placeholder="https://instagram.com/username"
                        >

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="facebookUrl"
                        >
                            Facebook
                        </label>

                        <input
                            type="url"
                            class="form-input"
                            id="facebookUrl"
                            name="facebook_url"
                            value="{{ old('facebook_url', $store->facebook_url) }}"
                            placeholder="https://facebook.com/username"
                        >

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="tiktokUrl"
                        >
                            TikTok
                        </label>

                        <input
                            type="url"
                            class="form-input"
                            id="tiktokUrl"
                            name="tiktok_url"
                            value="{{ old('tiktok_url', $store->tiktok_url) }}"
                            placeholder="https://tiktok.com/@username"
                        >

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="telegramUrl"
                        >
                            Telegram
                        </label>

                        <input
                            type="url"
                            class="form-input"
                            id="telegramUrl"
                            name="telegram_url"
                            value="{{ old('telegram_url', $store->telegram_url) }}"
                            placeholder="https://t.me/username"
                        >

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="xUrl"
                        >
                            X

                            <span>
                                Twitter سابقاً
                            </span>

                        </label>

                        <input
                            type="url"
                            class="form-input"
                            id="xUrl"
                            name="x_url"
                            value="{{ old('x_url', $store->x_url) }}"
                            placeholder="https://x.com/username"
                        >

                    </div>

                </div>

            </div>

        </div>


        {{-- =========================================================
             TERMS & PRIVACY
        ========================================================== --}}

        <div class="settings-card">

            <div class="settings-card-header">

                <h2>
                    الشروط والخصوصية
                </h2>

                <p>
                    المحتوى الذي يظهر للعملاء في صفحات الشروط والأحكام وسياسة الخصوصية
                </p>

            </div>


            <div class="settings-card-body">

                <div class="form-grid">

                    <div class="form-group full">

                        <label
                            class="form-label"
                            for="terms"
                        >
                            الشروط والأحكام
                        </label>

                        <textarea
                            class="form-textarea legal-textarea"
                            id="terms"
                            name="terms"
                            placeholder="اكتب الشروط والأحكام الخاصة بالمتجر..."
                        >{{ old('terms', $store->terms) }}</textarea>

                    </div>


                    <div class="form-group full">

                        <label
                            class="form-label"
                            for="privacyPolicy"
                        >
                            سياسة الخصوصية
                        </label>

                        <textarea
                            class="form-textarea legal-textarea"
                            id="privacyPolicy"
                            name="privacy_policy"
                            placeholder="اكتب سياسة الخصوصية الخاصة بالمتجر..."
                        >{{ old('privacy_policy', $store->privacy_policy) }}</textarea>

                    </div>

                </div>

            </div>

        </div>


        {{-- =========================================================
             OPERATING SETTINGS
        ========================================================== --}}

        <div class="settings-card">

            <div class="settings-card-header">

                <h2>
                    إعدادات التشغيل
                </h2>

                <p>
                    الإعدادات الأساسية لعمل المتجر والطلبات
                </p>

            </div>


            <div class="settings-card-body">

                <div class="form-grid">

                    <div class="form-group">

                        <label
                            class="form-label"
                            for="currency"
                        >
                            العملة
                        </label>

                        <select
                            class="form-select"
                            id="currency"
                            name="currency"
                            required
                        >

                            <option
                                value="IQD"
                                @selected(old('currency', $store->currency) === 'IQD')
                            >
                                الدينار العراقي (د.ع)
                            </option>

                            <option
                                value="USD"
                                @selected(old('currency', $store->currency) === 'USD')
                            >
                                الدولار الأمريكي ($)
                            </option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="deliveryFee"
                        >
                            أجور التوصيل
                        </label>

                        <input
                            type="number"
                            class="form-input"
                            id="deliveryFee"
                            name="delivery_fee"
                            value="{{ old('delivery_fee', $store->delivery_fee) }}"
                            min="0"
                            max="100000000"
                            step="1"
                            placeholder="0"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label
                            class="form-label"
                            for="minimumOrder"
                        >
                            الحد الأدنى للطلب

                            <span>
                                اختياري
                            </span>

                        </label>

                        <input
                            type="number"
                            class="form-input"
                            id="minimumOrder"
                            name="minimum_order"
                            value="{{ old('minimum_order', $store->minimum_order) }}"
                            min="0"
                            max="100000000"
                            step="1"
                            placeholder="0"
                            required
                        >

                    </div>

                </div>


                <div style="height:20px;"></div>


                {{-- Accept Orders --}}

                <div class="toggle-row">

                    <div class="toggle-info">

                        <h3>
                            استقبال الطلبات
                        </h3>

                        <p>
                            عند تعطيل هذا الخيار لن يتمكن العملاء من إتمام طلبات جديدة
                        </p>

                    </div>


                    <label class="switch">

                        <input
                            type="checkbox"
                            id="acceptOrders"
                            name="accept_orders"
                            value="1"
                            @checked(old('accept_orders', $store->accept_orders))
                        >

                        <span class="slider"></span>

                    </label>

                </div>


                {{-- Store Visibility --}}

                <div class="toggle-row">

                    <div class="toggle-info">

                        <h3>
                            ظهور المتجر
                        </h3>

                        <p>
                            إظهار المتجر للعملاء والسماح لهم بتصفحه
                        </p>

                    </div>


                    <label class="switch">

                        <input
                            type="checkbox"
                            id="storeVisible"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $store->is_active))
                        >

                        <span class="slider"></span>

                    </label>

                </div>

            </div>

        </div>


        {{-- =========================================================
             ACTIONS
        ========================================================== --}}

        <div class="settings-actions">

            <button
                type="submit"
                class="button button-primary"
                id="saveSettings"
            >
                حفظ التغييرات
            </button>


            <button
                type="button"
                class="button button-secondary"
                id="resetSettings"
            >
                إعادة تعيين
            </button>

        </div>


        {{-- =========================================================
             SAVE TOAST
        ========================================================== --}}

        <div
            class="save-toast"
            id="saveToast"
            role="alert"
            aria-live="polite"
        >

            <div
                class="save-toast-icon"
                id="saveToastIcon"
            >
                ✓
            </div>


            <div class="save-toast-content">

                <div
                    class="save-toast-title"
                    id="saveToastTitle"
                >
                    تم الحفظ
                </div>

                <div
                    class="save-toast-message"
                    id="saveToastMessage"
                >
                    تم حفظ إعدادات المتجر بنجاح.
                </div>

            </div>


            <button
                type="button"
                class="save-toast-close"
                id="saveToastClose"
                aria-label="إغلاق"
            >
                ×
            </button>

        </div>

    </form>

</div>

@endsection


@section('scripts')

<script>

    /*
    |--------------------------------------------------------------------------
    | Elements
    |--------------------------------------------------------------------------
    */

    const settingsForm =
        document.getElementById('settingsForm');

    const logoInput =
        document.getElementById('logoInput');

    const logoPreview =
        document.getElementById('logoPreview');

    const logoPlaceholder =
        document.getElementById('logoPlaceholder');

    const saveButton =
        document.getElementById('saveSettings');

    const resetButton =
        document.getElementById('resetSettings');

    const saveToast =
        document.getElementById('saveToast');

    const saveToastIcon =
        document.getElementById('saveToastIcon');

    const saveToastTitle =
        document.getElementById('saveToastTitle');

    const saveToastMessage =
        document.getElementById('saveToastMessage');

    const saveToastClose =
        document.getElementById('saveToastClose');

    let saveToastTimer = null;


    /*
    |--------------------------------------------------------------------------
    | Logo Preview
    |--------------------------------------------------------------------------
    */

    logoInput.addEventListener(
        'change',
        function () {

            const file = this.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {

                this.value = '';

                showMessage(
                    'صيغة الشعار غير مدعومة.',
                    true
                );

                return;
            }

            if (
                file.size >
                2 * 1024 * 1024
            ) {

                this.value = '';

                showMessage(
                    'حجم الشعار يجب ألا يتجاوز 2 ميجابايت.',
                    true
                );

                return;
            }

            const reader =
                new FileReader();

            reader.onload =
                function (event) {

                    logoPreview.src =
                        event.target.result;

                    logoPreview.style.display =
                        'block';

                    logoPlaceholder.style.display =
                        'none';
                };

            reader.readAsDataURL(file);
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Show Toast
    |--------------------------------------------------------------------------
    */

    function showMessage(
        message,
        isError = false
    ) {

        clearTimeout(saveToastTimer);

        saveToast.classList.toggle(
            'error',
            isError
        );


        if (isError) {

            saveToastIcon.textContent =
                '×';

            saveToastTitle.textContent =
                'تعذر الحفظ';

        } else {

            saveToastIcon.textContent =
                '✓';

            saveToastTitle.textContent =
                'تم الحفظ';
        }


        saveToastMessage.textContent =
            message;


        saveToast.classList.add(
            'show'
        );


        saveToastTimer =
            setTimeout(
                function () {

                    saveToast.classList.remove(
                        'show'
                    );

                },
                3000
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Close Toast
    |--------------------------------------------------------------------------
    */

    saveToastClose.addEventListener(
        'click',
        function () {

            clearTimeout(
                saveToastTimer
            );

            saveToast.classList.remove(
                'show'
            );
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Save Settings
    |--------------------------------------------------------------------------
    */

    settingsForm.addEventListener(
        'submit',
        async function (event) {

            event.preventDefault();


            saveButton.disabled =
                true;

            saveButton.textContent =
                'جاري الحفظ...';


            const formData =
                new FormData(settingsForm);


            try {

                const response =
                    await fetch(
                        settingsForm.action,
                        {
                            method: 'POST',

                            body: formData,

                            headers: {
                                'Accept':
                                    'application/json'
                            }
                        }
                    );


                const data =
                    await response.json();


                if (!response.ok) {

                    let message =
                        data.message ||
                        'تعذر حفظ الإعدادات.';


                    if (
                        response.status === 422 &&
                        data.errors
                    ) {

                        const firstError =
                            Object.values(
                                data.errors
                            )[0];


                        if (
                            Array.isArray(firstError) &&
                            firstError.length > 0
                        ) {

                            message =
                                firstError[0];
                        }
                    }


                    throw new Error(
                        message
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | Success Toast
                |--------------------------------------------------------------------------
                */

                showMessage(
                    data.message ||
                    'تم حفظ إعدادات المتجر بنجاح.'
                );


                /*
                |--------------------------------------------------------------------------
                | Replace Current Logo
                |--------------------------------------------------------------------------
                */

                if (
                    data.store &&
                    data.store.logo_path
                ) {

                    logoPreview.src =
                        '/storage/' +
                        data.store.logo_path;

                    logoPreview.style.display =
                        'block';

                    logoPlaceholder.style.display =
                        'none';
                }

            } catch (error) {

                showMessage(
                    error.message ||
                    'حدث خطأ غير متوقع. حاول مرة أخرى.',
                    true
                );

            } finally {

                saveButton.disabled =
                    false;

                saveButton.textContent =
                    'حفظ التغييرات';
            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Reset
    |--------------------------------------------------------------------------
    */

    resetButton.addEventListener(
        'click',
        function () {

            const confirmed =
                confirm(
                    'هل تريد إلغاء التغييرات الحالية وإعادة تحميل البيانات المحفوظة؟'
                );


            if (!confirmed) {
                return;
            }


            window.location.reload();
        }
    );

</script>

@endsection