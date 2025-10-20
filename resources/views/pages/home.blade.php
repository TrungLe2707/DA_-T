@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')

    {{-- Gọi banner ra here=============== --}}
    @include('partials.banner')


    <!-- Categories -->
    <section class="home-categories container">
        <h2 class="section-title">Danh mục sản phẩm</h2>
        <ul id="category-slider">
            <li>
                <div class="category-card">
                    <div class="category-icon"><i class="fab fa-apple"></i></div>
                    <div class="category-name">iPhone</div>
                </div>
            </li>
            <li>
                <div class="category-card">
                    <div class="category-icon"><i class="fab fa-android"></i></div>
                    <div class="category-name">Samsung</div>
                </div>
            </li>
            <li>
                <div class="category-card">
                    <div class="category-icon"><i class="fas fa-mobile"></i></div>
                    <div class="category-name">Xiaomi</div>
                </div>
            </li>
            <li>
                <div class="category-card">
                    <div class="category-icon"><i class="fas fa-mobile-alt"></i></div>
                    <div class="category-name">Oppo</div>
                </div>
            </li>
            <li>
                <div class="category-card">
                    <div class="category-icon"><i class="fas fa-phone"></i></div>
                    <div class="category-name">Realme</div>
                </div>
            </li>
            <li>
                <div class="category-card">
                    <div class="category-icon"><i class="fas fa-tablet-alt"></i></div>
                    <div class="category-name">Tablet</div>
                </div>
            </li>
            <li>
                <div class="category-card">
                    <div class="category-icon"><i class="fa-solid fa-ellipsis"></i></div>
                    <div class="category-name">Khác</div>
                </div>
            </li>
        </ul>
    </section>


    <!-- Best Selling Products -->
    <section class="home-products container">
        <h2 class="section-title">Sản phẩm bán chạy</h2>
        <div class="products-grid">
            <!-- Product 1 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://via.placeholder.com/200x200" alt="iPhone 14 Pro">
                </div>
                <div class="product-info">
                    <h3 class="product-name">iPhone 14 Pro 128GB</h3>
                    <div class="product-price">24.990.000₫</div>
                    <div class="product-actions">
                        <a href="/product_detail.html">
                            <button class="btn btn-outline">Chi tiết</button>
                        </a>
                        <a href="/payment.html">
                            <button class="btn btn-primary">Mua ngay</button>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://via.placeholder.com/200x200" alt="Samsung S23">
                </div>
                <div class="product-info">
                    <h3 class="product-name">Samsung Galaxy S23 5G</h3>
                    <div class="product-price">18.990.000₫</div>
                    <div class="product-actions">
                        <button class="btn btn-outline">Chi tiết</button>
                        <button class="btn btn-primary">Mua ngay</button>
                    </div>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://via.placeholder.com/200x200" alt="Xiaomi 13">
                </div>
                <div class="product-info">
                    <h3 class="product-name">Xiaomi 13 5G</h3>
                    <div class="product-price">15.990.000₫</div>
                    <div class="product-actions">
                        <button class="btn btn-outline">Chi tiết</button>
                        <button class="btn btn-primary">Mua ngay</button>
                    </div>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://via.placeholder.com/200x200" alt="Oppo Find X5">
                </div>
                <div class="product-info">
                    <h3 class="product-name">Oppo Find X5 Pro</h3>
                    <div class="product-price">17.990.000₫</div>
                    <div class="product-actions">
                        <button class="btn btn-outline">Chi tiết</button>
                        <button class="btn btn-primary">Mua ngay</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- iPhone Products -->
    <section class="home-products container">
        <h2 class="section-title">Điện thoại iPhone</h2>
        <div class="products-grid">
            <!-- Product 1 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://via.placeholder.com/200x200" alt="iPhone 14">
                </div>
                <div class="product-info">
                    <h3 class="product-name">iPhone 14 128GB</h3>
                    <div class="product-price">19.990.000₫</div>
                    <div class="product-actions">
                        <button class="btn btn-outline">Chi tiết</button>
                        <button class="btn btn-primary">Mua ngay</button>
                    </div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://via.placeholder.com/200x200" alt="iPhone 13">
                </div>
                <div class="product-info">
                    <h3 class="product-name">iPhone 13 128GB</h3>
                    <div class="product-price">15.990.000₫</div>
                    <div class="product-actions">
                        <button class="btn btn-outline">Chi tiết</button>
                        <button class="btn btn-primary">Mua ngay</button>
                    </div>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://via.placeholder.com/200x200" alt="iPhone 12">
                </div>
                <div class="product-info">
                    <h3 class="product-name">iPhone 12 64GB</h3>
                    <div class="product-price">12.990.000₫</div>
                    <div class="product-actions">
                        <button class="btn btn-outline">Chi tiết</button>
                        <button class="btn btn-primary">Mua ngay</button>
                    </div>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="product-card">
                <div class="product-image">
                    <img src="https://via.placeholder.com/200x200" alt="iPhone SE">
                </div>
                <div class="product-info">
                    <h3 class="product-name">iPhone SE 2022</h3>
                    <div class="product-price">10.990.000₫</div>
                    <div class="product-actions">
                        <button class="btn btn-outline">Chi tiết</button>
                        <button class="btn btn-primary">Mua ngay</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection


