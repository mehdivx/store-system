@extends('admin.layout')

@section('title', 'إدارة الأقسام')
@section('page-title', 'الأقسام')
@section('page-description', 'إدارة أقسام المنتجات وتنظيم ظهورها في المتجر')

@section('styles')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/categories.css') }}">
@endsection
@endsection

@section('content')
<div
    class="categories-page"
    id="categoriesPage"
    data-store-url="{{ route('admin.categories.store') }}"
    data-action-urls-url="{{ route('admin.categories.encrypted-action-urls') }}"
>
    <div class="admin-card">
        <div class="card-header">
            <div>
                <h2 class="card-title">أقسام المتجر</h2>
                <p class="card-description">أضف الأقسام وعدلها ونظم ظهورها في المتجر</p>
            </div>
            <button type="button" class="add-category-btn" id="addCategoryBtn">+ إضافة قسم</button>
        </div>

        <div class="categories-table-wrapper">
            <table class="categories-table">
                <thead>
                    <tr>
                        <th>القسم</th>
                        <th>عدد المنتجات</th>
                        <th>الترتيب</th>
                        <th>الحالة</th>
                        <th>الظهور</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="categoriesTableBody">
                    @foreach ($categories as $category)
                        <tr data-id="{{ $category->id }}">
                            <td>
                                <div class="category-info">
                                    <div class="category-icon">{{ $category->icon ?: '📦' }}</div>
                                    <div>
                                        <div class="category-name">{{ $category->name }}</div>
                                        <div class="category-id">ID: {{ $category->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="product-count">0</span></td>
                            <td><span class="order-number">{{ $category->sort_order }}</span></td>
                            <td>
                                @if ($category->is_visible)
                                    <span class="status-badge status-active">● نشط</span>
                                @else
                                    <span class="status-badge status-hidden">● مخفي</span>
                                @endif
                            </td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" class="visibility-toggle" {{ $category->is_visible ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </td>
                            <td>
                                <div class="actions">
                                    <button type="button" class="action-btn edit-btn" title="تعديل"
                                        data-id="{{ $category->id }}"
                                        data-name="{{ $category->name }}"
                                        data-description="{{ $category->description }}"
                                        data-icon="{{ $category->icon }}">✏️</button>
                                    <button type="button" class="action-btn delete delete-btn" title="حذف"
                                        data-id="{{ $category->id }}">🗑️</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="empty-message" id="emptyMessage"
                style="{{ $categories->isEmpty() ? 'display:block;' : '' }}">
                <div class="empty-icon">📂</div>
                <div class="empty-title">لا توجد أقسام</div>
                <div class="empty-description">أضف أول قسم للمتجر حتى تبدأ بتنظيم المنتجات</div>
            </div>
        </div>
    </div>
</div>

<div class="modal-overlay" id="categoryModal">
    <div class="modal">
        <div class="modal-header">
            <div>
                <h2 class="modal-title" id="modalTitle">إضافة قسم</h2>
                <p class="modal-description">أدخل معلومات القسم الأساسية</p>
            </div>
            <button type="button" class="close-modal" id="closeModal">×</button>
        </div>

        <form id="categoryForm">
            @csrf
            <input type="hidden" id="editingId" value="">

            <div class="form-grid">
                <div class="form-group full">
                    <label class="form-label" for="categoryName">اسم القسم</label>
                    <input type="text" id="categoryName" class="form-input"
                        placeholder="مثال: ملابس رجالية" required>
                </div>

                <div class="form-group full">
                    <label class="form-label" for="categoryDescription">وصف القسم</label>
                    <textarea id="categoryDescription" class="form-textarea"
                        placeholder="وصف مختصر للقسم"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="categoryOrder">ترتيب القسم</label>
                    <input type="number" id="categoryOrder" class="form-input"
                        value="1" min="1" max="1000000">
                </div>

                <div class="form-group">
                    <label class="form-label" for="categoryIcon">رمز القسم</label>
                    <input type="text" id="categoryIcon" class="form-input"
                        value="📦" maxlength="20">
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" id="cancelModal">إلغاء</button>
                <button type="submit" class="btn btn-primary" id="saveCategoryBtn">حفظ القسم</button>
            </div>
        </form>
    </div>
</div>

<div class="toast" id="toast"></div>
@endsection

@section('scripts')

@section('scripts')
    <script src="{{ asset('js/admin/categories.js') }}" defer></script>
@endsection
@endsection
