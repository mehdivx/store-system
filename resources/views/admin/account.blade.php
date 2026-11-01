
@extends('admin.layout')

@section('title', 'حسابي')
@section('page-title', 'حسابي')
@section('page-description', 'إدارة معلومات حسابك وكلمة المرور')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/account.css') }}">
@endsection

@section('content')
<div class="account-page">

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="account-grid">

        {{-- معلومات الحساب --}}
        <div class="account-card">
            <div class="card-header">
                <div class="card-icon">👤</div>

                <div>
                    <h2>معلومات الحساب</h2>
                    <p>إدارة معلومات حساب صاحب المتجر</p>
                </div>
            </div>

            <div class="account-summary">
                <div class="avatar">
                    {{ mb_substr($user->name, 0, 1) }}
                </div>

                <div class="summary-info">
                    <h3>{{ $user->name }}</h3>
                    <p>{{ $user->email }}</p>
                </div>
            </div>

            <form
                method="POST"
                action="{{ route('admin.account.update') }}"
            >
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="name">الاسم</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-input"
                        value="{{ old('name', $user->name) }}"
                        minlength="3"
                        maxlength="100"
                        autocomplete="name"
                        required
                    >

                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">
                        البريد الإلكتروني
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        value="{{ old('email', $user->email) }}"
                        maxlength="255"
                        autocomplete="email"
                        @if ($user->google_id)
                            readonly
                        @endif
                        required
                    >

                    @if ($user->google_id)
                        <div class="form-hint">
                            هذا البريد مرتبط بحساب Google ولا يمكن تغييره من هنا.
                        </div>
                    @endif

                    @error('email')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="card-footer">
                    <button type="submit" class="save-btn">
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

            <form
                method="POST"
                action="{{ route('admin.account.password.update') }}"
            >
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="currentPassword">
                        كلمة المرور الحالية
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="currentPassword"
                            name="current_password"
                            class="form-input"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-password-toggle="currentPassword"
                            aria-label="إظهار كلمة المرور"
                            aria-pressed="false"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    @error('current_password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="newPassword">
                        كلمة المرور الجديدة
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="newPassword"
                            name="new_password"
                            class="form-input"
                            autocomplete="new-password"
                            minlength="12"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-password-toggle="newPassword"
                            aria-label="إظهار كلمة المرور"
                            aria-pressed="false"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    <div class="form-hint">
                        12 حرفاً على الأقل، وتحتوي على حرف كبير وصغير ورقم ورمز.
                    </div>

                    @error('new_password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirmPassword">
                        تأكيد كلمة المرور الجديدة
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="confirmPassword"
                            name="new_password_confirmation"
                            class="form-input"
                            autocomplete="new-password"
                            minlength="12"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-password-toggle="confirmPassword"
                            aria-label="إظهار كلمة المرور"
                            aria-pressed="false"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    @error('new_password_confirmation')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="card-footer">
                    <button type="submit" class="save-btn">
                        تحديث كلمة المرور
                    </button>
                </div>
            </form>

            <a href="{{ route('password.request') }}" class="forgot-link">
                نسيت كلمة المرور؟
            </a>
        </div>

        {{-- تسجيل الخروج --}}
        <div class="account-card full">
            <div class="logout-card">
                <div class="logout-info">
                    <div class="logout-icon">↪</div>

                    <div>
                        <h3>تسجيل الخروج</h3>
                        <p>تسجيل الخروج من لوحة تحكم المتجر على هذا الجهاز</p>
                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('admin.account.logout') }}"
                >
                    @csrf

                    <button type="submit" class="logout-btn">
                        تسجيل الخروج
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin/account.js') }}" defer></script>
@endpush
