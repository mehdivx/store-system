<?php

use Illuminate\Support\Facades\Route;

//Index
Route::get('/', function () {
    return view('home');
});

//products
Route::get('/products', function () {return view('products');});

//product-details
Route::get('/products/{id}', function ($id)
 {return view('product-details', ['productId' => $id]);});

//cart
Route::get('/cart', function () {
    return view('cart');
});

//checkout
Route::get('/checkout', function () {
    return view('checkout');
});

//login
Route::get('/login', function () {
    return view('login');
});

//register
Route::get('/register', function () {
    return view('register');
});

//forgot-password
Route::get('/forgot-password', function () {
    return view('forgot-password');
});

//favorites
Route::get('/favorites', function () {
    return view('favorites');
});

//profile
Route::get('/profile', function () {
    return view('profile');
});

//orders
Route::get('/orders', function () {
    return view('orders');
});

//order-details
Route::get('/orders/{id}', function ($id) {
    return view('order-details', ['orderId' => $id]);
});

//addresses
Route::get('/addresses', function () {
    return view('addresses');
});

//categories
Route::get('/categories', function () {
    return view('categories');
});


// Admin
Route::get('/admin', function () {
    return view('admin.dashboard');
});

//admin/store-settings
Route::get('/admin/store-settings', function () {
    return view('admin.store-settings');
});

//admin/categories
Route::get('/admin/categories', function () {
    return view('admin.categories');
});

//admin/products
Route::get('/admin/products', function () {
    return view('admin.products');
});

//admin/inventory
Route::get('/admin/inventory', function () {
    return view('admin.inventory');
});

//admin/orders
Route::get('/admin/orders', function () {
    return view('admin.orders');
});

//admin/customers
Route::get('/admin/customers', function () {
    return view('admin.customers');
});

//admin/discounts
Route::get('/admin/discounts', function () {
    return view('admin.discounts');
});

//admin/coupons
Route::get('/admin/coupons', function () {
    return view('admin.coupons');
});

//admin//account
Route::get('/admin/account', function () {
    return view('admin.account');
});