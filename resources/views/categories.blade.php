@extends('layouts.app')

@section('title', 'الأقسام')

@section('content')

<div class="categories-page">

    <div class="page-header">

        <div>
            <div class="breadcrumb">
                <a href="/">الرئيسية</a>
                <span>/</span>
                <span>الأقسام</span>
            </div>

            <h1>أقسام المتجر</h1>

            <p>
                تصفح منتجاتنا حسب القسم
            </p>
        </div>

    </div>


    <div class="categories-grid">

        <a href="/products?category=ملابس" class="category-card">
            <div class="category-icon">👕</div>

            <div class="category-info">
                <h2>ملابس</h2>
                <p>32 منتج</p>
            </div>

            <span class="category-arrow">←</span>
        </a>


        <a href="/products?category=إلكترونيات" class="category-card">
            <div class="category-icon">💻</div>

            <div class="category-info">
                <h2>إلكترونيات</h2>
                <p>45 منتج</p>
            </div>

            <span class="category-arrow">←</span>
        </a>


        <a href="/products?category=إكسسوارات" class="category-card">
            <div class="category-icon">🕶️</div>

            <div class="category-info">
                <h2>إكسسوارات</h2>
                <p>27 منتج</p>
            </div>

            <span class="category-arrow">←</span>
        </a>


        <a href="/products?category=المنزل" class="category-card">
            <div class="category-icon">🏠</div>

            <div class="category-info">
                <h2>المنزل</h2>
                <p>38 منتج</p>
            </div>

            <span class="category-arrow">←</span>
        </a>


        <a href="/products?category=ألعاب" class="category-card">
            <div class="category-icon">🎮</div>

            <div class="category-info">
                <h2>ألعاب</h2>
                <p>21 منتج</p>
            </div>

            <span class="category-arrow">←</span>
        </a>


        <a href="/products?category=رياضة" class="category-card">
            <div class="category-icon">⚽</div>

            <div class="category-info">
                <h2>رياضة</h2>
                <p>19 منتج</p>
            </div>

            <span class="category-arrow">←</span>
        </a>

    </div>

</div>


<style>

.categories-page {
    max-width: 1180px;
    margin: 0 auto;
    padding: 35px 20px 70px;
    direction: rtl;
}

.page-header {
    margin-bottom: 35px;
}

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #888;
    font-size: 14px;
    margin-bottom: 15px;
}

.breadcrumb a {
    color: #555;
    text-decoration: none;
}

.page-header h1 {
    margin: 0 0 8px;
    font-size: 32px;
    color: #171717;
}

.page-header p {
    margin: 0;
    color: #777;
    font-size: 15px;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.category-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 24px;
    background: white;
    border: 1px solid #e8e8e8;
    border-radius: 18px;
    text-decoration: none;
    color: inherit;
    transition: .25s;
    overflow: hidden;
}

.category-card:hover {
    transform: translateY(-4px);
    border-color: #d5d5d5;
    box-shadow: 0 12px 30px rgba(0,0,0,.07);
}

.category-icon {
    width: 65px;
    height: 65px;
    border-radius: 16px;
    background: #f5f5f5;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    flex-shrink: 0;
}

.category-info {
    flex: 1;
}

.category-info h2 {
    margin: 0 0 7px;
    font-size: 18px;
    color: #171717;
}

.category-info p {
    margin: 0;
    color: #888;
    font-size: 13px;
}

.category-arrow {
    color: #777;
    font-size: 20px;
    transition: .2s;
}

.category-card:hover .category-arrow {
    transform: translateX(-4px);
    color: #111827;
}

@media (max-width: 850px) {

    .categories-grid {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media (max-width: 550px) {

    .categories-page {
        padding: 25px 14px 50px;
    }

    .categories-grid {
        grid-template-columns: 1fr;
    }

    .page-header h1 {
        font-size: 27px;
    }

}

</style>

@endsection