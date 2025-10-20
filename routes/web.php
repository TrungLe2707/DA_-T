<?php

use Illuminate\Support\Facades\Route;

// Trang chủ
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Liên hệ
Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

// Danh sách sản phẩm
Route::get('/products', function () {
    return view('pages.products.product');
})->name('products.list');

// Chi tiết sản phẩm
Route::get('/products/product_detail', function () {
    // Truyền biến $id vào view (để bạn dùng hiển thị sau này)
    return view('pages.products.product_detail');
})->name('products.detail');

// Giỏ hàng
Route::get('/cart', function () {
    return view('pages.cart');
})->name('cart');

?>
