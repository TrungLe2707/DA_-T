@extends('layouts.app')

@section('title', 'Sản phẩm')

@section('content')

<style>
    .btn {
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .btn-outline {
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            background-color: transparent;
        }

        .btn-outline:hover {
            background-color: var(--primary-color);
            color: white;
        }
</style>

<!-- Breadcrumb -->
    <section class="breadcrumb">
        <div class="container">
            <ul class="breadcrumb-list">
                <li class="breadcrumb-item"><a href="index.html">Trang chủ</a></li>
                <li class="breadcrumb-item">Sản phẩm</li>
                <li class="breadcrumb-item">Điện thoại</li>
            </ul>
        </div>
    </section>


<!-- Product Page -->
    <div class="container">
        <div class="product-page">
            <!-- Sidebar Filters -->
            <aside class="product-sidebar">
                <div class="product-filter-toggle" id="filter-toggle">
                    <span>Bộ lọc sản phẩm</span>
                    <i class="fas fa-chevron-down"></i>
                </div>

                <div class="product-filter" id="product-filter">


                    <div class="product-filter-group">
                        <h4 class="product-filter-group-title">Thương hiệu</h4>
                        <div class="product-filter-options">
                            <label class="product-filter-option">
                                <input type="checkbox" class="product-filter-checkbox" checked>
                                <span>Apple</span>
                            </label>
                            <label class="product-filter-option">
                                <input type="checkbox" class="product-filter-checkbox">
                                <span>Samsung</span>
                            </label>
                            <label class="product-filter-option">
                                <input type="checkbox" class="product-filter-checkbox">
                                <span>Xiaomi</span>
                            </label>
                            <label class="product-filter-option">
                                <input type="checkbox" class="product-filter-checkbox">
                                <span>Oppo</span>
                            </label>
                            <label class="product-filter-option">
                                <input type="checkbox" class="product-filter-checkbox">
                                <span>Realme</span>
                            </label>
                        </div>
                    </div>

                    <div class="product-filter-group">
                        <h4 class="product-filter-group-title">Mức giá</h4>
                        <div class="product-filter-options">
                            <label class="product-filter-option">
                                <input type="radio" name="price" class="product-filter-checkbox" checked>
                                <span>Tất cả</span>
                            </label>
                            <label class="product-filter-option">
                                <input type="radio" name="price" class="product-filter-checkbox">
                                <span>Dưới 5 triệu</span>
                            </label>
                            <label class="product-filter-option">
                                <input type="radio" name="price" class="product-filter-checkbox">
                                <span>5 - 10 triệu</span>
                            </label>
                            <label class="product-filter-option">
                                <input type="radio" name="price" class="product-filter-checkbox">
                                <span>10 - 15 triệu</span>
                            </label>
                            <label class="product-filter-option">
                                <input type="radio" name="price" class="product-filter-checkbox">
                                <span>Trên 15 triệu</span>
                            </label>
                        </div>
                    </div>

                    <div class="product-filter-group">
                        <h4 class="product-filter-group-title">Dung lượng bộ nhớ</h4>
                        <div class="product-filter-options">
                            <label class="product-filter-option">
                                <input type="checkbox" class="product-filter-checkbox">
                                <span>64GB</span>
                            </label>
                            <label class="product-filter-option">
                                <input type="checkbox" class="product-filter-checkbox" checked>
                                <span>128GB</span>
                            </label>
                            <label class="product-filter-option">
                                <input type="checkbox" class="product-filter-checkbox">
                                <span>256GB</span>
                            </label>
                            <label class="product-filter-option">
                                <input type="checkbox" class="product-filter-checkbox">
                                <span>512GB</span>
                            </label>
                            <label class="product-filter-option">
                                <input type="checkbox" class="product-filter-checkbox">
                                <span>1TB</span>
                            </label>
                        </div>
                    </div>

                    <button class="product-filter-btn">Áp dụng bộ lọc</button>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="product-main">
                <div class="product-toolbar">
                    <div class="product-toolbar-result">Hiển thị 1-12 của 45 sản phẩm</div>
                    <div class="product-toolbar-sort">
                        <span>Sắp xếp theo:</span>
                        <select class="product-sort-select">
                            <option value="default">Mặc định</option>
                            <option value="price-asc">Giá tăng dần</option>
                            <option value="price-desc">Giá giảm dần</option>
                            <option value="newest">Mới nhất</option>
                            <option value="bestseller">Bán chạy</option>
                        </select>
                    </div>
                </div>

                <div class="product-grid">
                    <!-- Product 1 -->
                    <div class="product-card">
                        <div class="product-card-image">
                            <img src="https://via.placeholder.com/200x200" alt="iPhone 14 Pro">
                        </div>
                        <div class="product-card-info">
                            <h3 class="product-card-name">iPhone 14 Pro 128GB</h3>
                            <div class="product-card-specs">Màn hình 6.1", RAM 6GB</div>
                            <div class="product-card-price">24.990.000₫</div>
                            <div class="product-card-actions">
                                <button class="btn btn-outline">Chi tiết</button>
                                <button class="btn btn-primary">Mua ngay</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 2 -->
                    <div class="product-card">
                        <div class="product-card-image">
                            <img src="https://via.placeholder.com/200x200" alt="Samsung S23">
                        </div>
                        <div class="product-card-info">
                            <h3 class="product-card-name">Samsung Galaxy S23 5G</h3>
                            <div class="product-card-specs">Màn hình 6.1", RAM 8GB</div>
                            <div class="product-card-price">18.990.000₫</div>
                            <div class="product-card-actions">
                                <button class="btn btn-outline">Chi tiết</button>
                                <button class="btn btn-primary">Mua ngay</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="product-card">
                        <div class="product-card-image">
                            <img src="https://via.placeholder.com/200x200" alt="Xiaomi 13">
                        </div>
                        <div class="product-card-info">
                            <h3 class="product-card-name">Xiaomi 13 5G</h3>
                            <div class="product-card-specs">Màn hình 6.36", RAM 8GB</div>
                            <div class="product-card-price">15.990.000₫</div>
                            <div class="product-card-actions">
                                <button class="btn btn-outline">Chi tiết</button>
                                <button class="btn btn-primary">Mua ngay</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 4 -->
                    <div class="product-card">
                        <div class="product-card-image">
                            <img src="https://via.placeholder.com/200x200" alt="Oppo Find X5">
                        </div>
                        <div class="product-card-info">
                            <h3 class="product-card-name">Oppo Find X5 Pro</h3>
                            <div class="product-card-specs">Màn hình 6.7", RAM 12GB</div>
                            <div class="product-card-price">17.990.000₫</div>
                            <div class="product-card-actions">
                                <button class="btn btn-outline">Chi tiết</button>
                                <button class="btn btn-primary">Mua ngay</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 5 -->
                    <div class="product-card">
                        <div class="product-card-image">
                            <img src="https://via.placeholder.com/200x200" alt="iPhone 14">
                        </div>
                        <div class="product-card-info">
                            <h3 class="product-card-name">iPhone 14 128GB</h3>
                            <div class="product-card-specs">Màn hình 6.1", RAM 6GB</div>
                            <div class="product-card-price">19.990.000₫</div>
                            <div class="product-card-actions">
                                <button class="btn btn-outline">Chi tiết</button>
                                <button class="btn btn-primary">Mua ngay</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 6 -->
                    <div class="product-card">
                        <div class="product-card-image">
                            <img src="https://via.placeholder.com/200x200" alt="iPhone 13">
                        </div>
                        <div class="product-card-info">
                            <h3 class="product-card-name">iPhone 13 128GB</h3>
                            <div class="product-card-specs">Màn hình 6.1", RAM 4GB</div>
                            <div class="product-card-price">15.990.000₫</div>
                            <div class="product-card-actions">
                                <button class="btn btn-outline">Chi tiết</button>
                                <button class="btn btn-primary">Mua ngay</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 7 -->
                    <div class="product-card">
                        <div class="product-card-image">
                            <img src="https://via.placeholder.com/200x200" alt="Samsung Z Flip4">
                        </div>
                        <div class="product-card-info">
                            <h3 class="product-card-name">Samsung Galaxy Z Flip4</h3>
                            <div class="product-card-specs">Màn hình gập, RAM 8GB</div>
                            <div class="product-card-price">20.990.000₫</div>
                            <div class="product-card-actions">
                                <button class="btn btn-outline">Chi tiết</button>
                                <button class="btn btn-primary">Mua ngay</button>
                            </div>
                        </div>
                    </div>

                    <!-- Product 8 -->
                    <div class="product-card">
                        <div class="product-card-image">
                            <img src="https://via.placeholder.com/200x200" alt="Xiaomi 12T">
                        </div>
                        <div class="product-card-info">
                            <h3 class="product-card-name">Xiaomi 12T Pro</h3>
                            <div class="product-card-specs">Màn hình 6.67", RAM 12GB</div>
                            <div class="product-card-price">14.990.000₫</div>
                            <div class="product-card-actions">
                                <button class="btn btn-outline">Chi tiết</button>
                                <button class="btn btn-primary">Mua ngay</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="product-pagination">
                    <ul class="product-pagination-list">
                        <li class="product-pagination-item"><i class="fas fa-chevron-left"></i></li>
                        <li class="product-pagination-item active">1</li>
                        <li class="product-pagination-item">2</li>
                        <li class="product-pagination-item">3</li>
                        <li class="product-pagination-item">4</li>
                        <li class="product-pagination-item"><i class="fas fa-chevron-right"></i></li>
                    </ul>
                </div>
            </main>
        </div>
    </div>

@endsection
