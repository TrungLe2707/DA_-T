@extends('layouts.app')

@section('title', 'Chi tiết sản phẩm')

@section('content')

    <style>
        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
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
            margin-top: 10px;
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
                <li class="breadcrumb-item">Giỏ hàng</li>
            </ul>
        </div>
    </section>

    <!-- Cart Page -->
    <div class="container">
        <div class="cart-page">
            <!-- Cart Items -->
            <div class="cart-items">
                <div class="cart-header">
                    <h2 class="cart-title">Giỏ hàng của bạn</h2>
                    <div class="cart-count-badge">3 sản phẩm</div>
                </div>

                <!-- Cart Item 1 -->
                <div class="cart-item">
                    <div class="cart-item-image">
                        <img src="https://via.placeholder.com/150x150" alt="iPhone 14 Pro">
                    </div>
                    <div class="cart-item-details">
                        <div class="cart-item-info">
                            <h3 class="cart-item-name">iPhone 14 Pro 128GB</h3>
                            <div class="cart-item-specs">Màu: Tím - Bộ nhớ: 128GB</div>
                            <div class="cart-item-price">24.990.000₫</div>
                        </div>
                        <div class="cart-item-actions">
                            <div class="cart-item-quantity">
                                <button class="cart-quantity-btn decrease">-</button>
                                <input type="text" class="cart-quantity-input" value="1" readonly>
                                <button class="cart-quantity-btn increase">+</button>
                            </div>
                            <button class="cart-item-remove">
                                <i class="fas fa-trash"></i>
                                Xóa
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Cart Item 2 -->
                <div class="cart-item">
                    <div class="cart-item-image">
                        <img src="https://via.placeholder.com/150x150" alt="Samsung Galaxy S23">
                    </div>
                    <div class="cart-item-details">
                        <div class="cart-item-info">
                            <h3 class="cart-item-name">Samsung Galaxy S23 5G</h3>
                            <div class="cart-item-specs">Màu: Đen - Bộ nhớ: 256GB</div>
                            <div class="cart-item-price">18.990.000₫</div>
                        </div>
                        <div class="cart-item-actions">
                            <div class="cart-item-quantity">
                                <button class="cart-quantity-btn decrease">-</button>
                                <input type="text" class="cart-quantity-input" value="1" readonly>
                                <button class="cart-quantity-btn increase">+</button>
                            </div>
                            <button class="cart-item-remove">
                                <i class="fas fa-trash"></i>
                                Xóa
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Cart Item 3 -->
                <div class="cart-item">
                    <div class="cart-item-image">
                        <img src="https://via.placeholder.com/150x150" alt="AirPods Pro">
                    </div>
                    <div class="cart-item-details">
                        <div class="cart-item-info">
                            <h3 class="cart-item-name">AirPods Pro 2</h3>
                            <div class="cart-item-specs">Màu: Trắng</div>
                            <div class="cart-item-price">5.990.000₫</div>
                        </div>
                        <div class="cart-item-actions">
                            <div class="cart-item-quantity">
                                <button class="cart-quantity-btn decrease">-</button>
                                <input type="text" class="cart-quantity-input" value="1" readonly>
                                <button class="cart-quantity-btn increase">+</button>
                            </div>
                            <button class="cart-item-remove">
                                <i class="fas fa-trash"></i>
                                Xóa
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cart Summary -->
            <div class="cart-summary">
                <h3 class="cart-summary-title">Tóm tắt đơn hàng</h3>

                <div class="cart-summary-row">
                    <span class="cart-summary-label">Tạm tính</span>
                    <span class="cart-summary-value">49.970.000₫</span>
                </div>

                <div class="cart-summary-row">
                    <span class="cart-summary-label">Giảm giá</span>
                    <span class="cart-summary-value">-2.000.000₫</span>
                </div>

                <div class="cart-summary-row">
                    <span class="cart-summary-label">Phí vận chuyển</span>
                    <span class="cart-summary-value">Miễn phí</span>
                </div>

                <div class="cart-summary-total">
                    <span class="cart-summary-label">Tổng cộng</span>
                    <span class="cart-summary-value">47.970.000₫</span>
                </div>

                <div class="cart-summary-note">
                    <i class="fas fa-info-circle"></i>
                    <span>Bao gồm VAT. Miễn phí vận chuyển toàn quốc.</span>
                </div>

                <button class="btn btn-primary" id="cart-checkout-btn">
                    <i class="fas fa-credit-card"></i>
                    Tiến hành đặt hàng
                </button>

                <a href="products.html" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i>
                    Tiếp tục mua hàng
                </a>
            </div>
        </div>

        <!-- Continue Shopping -->
        <div class="cart-continue">
            <h3 class="cart-continue-title">Có thể bạn quan tâm</h3>
            <div class="cart-continue-grid">
                <!-- Product 1 -->
                <div class="cart-continue-product">
                    <div class="cart-continue-image">
                        <img src="https://via.placeholder.com/120x120" alt="iPhone 14">
                    </div>
                    <h4 class="cart-continue-name">iPhone 14 128GB</h4>
                    <div class="cart-continue-price">19.990.000₫</div>
                </div>

                <!-- Product 2 -->
                <div class="cart-continue-product">
                    <div class="cart-continue-image">
                        <img src="https://via.placeholder.com/120x120" alt="Samsung Galaxy Buds">
                    </div>
                    <h4 class="cart-continue-name">Samsung Galaxy Buds2</h4>
                    <div class="cart-continue-price">2.490.000₫</div>
                </div>

                <!-- Product 3 -->
                <div class="cart-continue-product">
                    <div class="cart-continue-image">
                        <img src="https://via.placeholder.com/120x120" alt="Apple Watch">
                    </div>
                    <h4 class="cart-continue-name">Apple Watch Series 8</h4>
                    <div class="cart-continue-price">10.990.000₫</div>
                </div>

                <!-- Product 4 -->
                <div class="cart-continue-product">
                    <div class="cart-continue-image">
                        <img src="https://via.placeholder.com/120x120" alt="Samsung Charger">
                    </div>
                    <h4 class="cart-continue-name">Sạc nhanh 25W</h4>
                    <div class="cart-continue-price">490.000₫</div>
                </div>
            </div>
        </div>
    </div>

@endsection
