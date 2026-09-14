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

    .toggle-row:first-child {
        padding-top: 0;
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
        box-shadow: 0 1px 3px rgba(0,0,0,0.15);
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

    .button-secondary {
        background: #f3f4f6;
        color: #374151;
    }

    .button-secondary:hover {
        background: #e5e7eb;
    }

    .save-message {
        display: none;
        padding: 12px 15px;
        margin-top: 15px;
        border-radius: 9px;
        background: #f0fdf4;
        color: #15803d;
        font-size: 12px;
        font-weight: 700;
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

</style>

@endsection


@section('content')

<div class="settings-wrapper">

    <!-- Store Information -->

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

                    <label class="form-label">
                        اسم المتجر
                    </label>

                    <input
                        type="text"
                        class="form-input"
                        id="storeName"
                        value="متجرنا"
                        placeholder="مثال: متجرنا">

                </div>


                <div class="form-group">

                    <label class="form-label">
                        اسم الموقع
                        <span>يظهر في تبويب المتصفح</span>
                    </label>

                    <input
                        type="text"
                        class="form-input"
                        id="siteName"
                        value="متجرنا | تسوق بسهولة"
                        placeholder="اسم الموقع">

                </div>


                <div class="form-group full">

                    <label class="form-label">
                        وصف المتجر
                    </label>

                    <textarea
                        class="form-textarea"
                        id="storeDescription"
                        placeholder="اكتب وصفًا مختصرًا عن المتجر">متجر إلكتروني يوفر مجموعة متنوعة من المنتجات المختارة بعناية.</textarea>

                </div>


                <div class="form-group full">

                    <label class="form-label">
                        شعار المتجر
                    </label>

                    <div class="logo-upload">

                        <div class="logo-preview">

                            <img id="logoPreview" alt="شعار المتجر">

                            <div class="logo-placeholder" id="logoPlaceholder">
                                م
                            </div>

                        </div>


                        <div class="upload-area">

                            <label class="upload-button">

                                اختيار الشعار

                                <input
                                    type="file"
                                    id="logoInput"
                                    accept="image/*"
                                    hidden>

                            </label>

                            <div class="upload-note">
                                يفضل استخدام صورة مربعة وبصيغة PNG أو JPG
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Contact Information -->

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

                    <label class="form-label">
                        رقم الهاتف
                    </label>

                    <input
                        type="tel"
                        class="form-input"
                        value="07700000000"
                        placeholder="07xxxxxxxxx">

                </div>


                <div class="form-group">

                    <label class="form-label">
                        WhatsApp
                    </label>

                    <input
                        type="tel"
                        class="form-input"
                        value="07700000000"
                        placeholder="07xxxxxxxxx">

                </div>


                <div class="form-group">

                    <label class="form-label">
                        البريد الإلكتروني
                    </label>

                    <input
                        type="email"
                        class="form-input"
                        value="info@example.com"
                        placeholder="example@email.com">

                </div>


                <div class="form-group">

                    <label class="form-label">
                        العنوان
                    </label>

                    <input
                        type="text"
                        class="form-input"
                        value="البصرة - العراق"
                        placeholder="عنوان المتجر">

                </div>

            </div>

        </div>

    </div>


    <!-- Operating Settings -->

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

                    <label class="form-label">
                        العملة
                    </label>

                    <select class="form-select">

                        <option selected>
                            الدينار العراقي (د.ع)
                        </option>

                        <option>
                            الدولار الأمريكي ($)
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label class="form-label">
                        أجور التوصيل
                    </label>

                    <input
                        type="number"
                        class="form-input"
                        value="5000"
                        min="0"
                        placeholder="0">

                </div>


                <div class="form-group">

                    <label class="form-label">
                        الحد الأدنى للطلب
                        <span>اختياري</span>
                    </label>

                    <input
                        type="number"
                        class="form-input"
                        value="0"
                        min="0"
                        placeholder="0">

                </div>

            </div>


            <div style="height:20px;"></div>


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
                        checked>

                    <span class="slider"></span>

                </label>

            </div>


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
                        checked>

                    <span class="slider"></span>

                </label>

            </div>

        </div>

    </div>


    <!-- Save -->

    <div class="settings-actions">

        <button
            type="button"
            class="button button-primary"
            id="saveSettings">

            حفظ التغييرات

        </button>


        <button
            type="button"
            class="button button-secondary"
            id="resetSettings">

            إعادة تعيين

        </button>

    </div>


    <div class="save-message" id="saveMessage">
        تم حفظ التغييرات بنجاح
    </div>

</div>

@endsection


@section('scripts')

<script>

    const logoInput = document.getElementById('logoInput');
    const logoPreview = document.getElementById('logoPreview');
    const logoPlaceholder = document.getElementById('logoPlaceholder');

    /*
    |--------------------------------------------------------------------------
    | Logo Preview
    |--------------------------------------------------------------------------
    */

    logoInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {

            logoPreview.src = event.target.result;

            logoPreview.style.display = 'block';

            logoPlaceholder.style.display = 'none';

        };

        reader.readAsDataURL(file);

    });


    /*
    |--------------------------------------------------------------------------
    | Save Demo
    |--------------------------------------------------------------------------
    */

    const saveButton = document.getElementById('saveSettings');
    const saveMessage = document.getElementById('saveMessage');

    saveButton.addEventListener('click', function () {

        saveButton.disabled = true;

        saveButton.textContent = 'جاري الحفظ...';

        setTimeout(function () {

            saveButton.disabled = false;

            saveButton.textContent = 'حفظ التغييرات';

            saveMessage.style.display = 'block';

            setTimeout(function () {

                saveMessage.style.display = 'none';

            }, 3000);

        }, 700);

    });


    /*
    |--------------------------------------------------------------------------
    | Reset Demo
    |--------------------------------------------------------------------------
    */

    document.getElementById('resetSettings')
        .addEventListener('click', function () {

            const confirmed = confirm(
                'هل تريد إعادة الحقول إلى البيانات التجريبية؟'
            );

            if (!confirmed) {
                return;
            }

            document.getElementById('storeName').value = 'متجرنا';

            document.getElementById('siteName').value =
                'متجرنا | تسوق بسهولة';

            document.getElementById('storeDescription').value =
                'متجر إلكتروني يوفر مجموعة متنوعة من المنتجات المختارة بعناية.';

            logoInput.value = '';

            logoPreview.style.display = 'none';

            logoPlaceholder.style.display = 'flex';

        });

</script>

@endsection