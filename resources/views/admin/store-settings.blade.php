@extends('admin.layout')

@section('title', 'إعدادات المتجر')

@section('page-title', 'إعدادات المتجر')

@section('page-description', 'إدارة معلومات المتجر وإعدادات التشغيل')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/store-settings.css') }}">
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
    <script src="{{ asset('js/admin/store-settings.js') }}?v=2" defer></script>
@endsection