@extends('layouts.app')

@section('title', 'Chi tiết sản phẩm')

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
                <li class="breadcrumb-item"><a href="products.html">Sản phẩm</a></li>
                <li class="breadcrumb-item"><a href="#">iPhone</a></li>
                <li class="breadcrumb-item">iPhone 14 Pro 128GB</li>
            </ul>
        </div>
    </section>


    <!-- Product Detail -->
    <div class="container">
        <div class="product-detail-page">
            <!-- Product Gallery -->
            <div class="product-detail-gallery">
                <div class="product-detail-main-image">
                    <img src="https://via.placeholder.com/400x400" alt="iPhone 14 Pro" id="product-detail-main-img">
                </div>
                <div class="product-detail-thumbnails">
                    <div class="product-detail-thumbnail active" data-image="https://via.placeholder.com/400x400">
                        <img src="https://via.placeholder.com/100x100" alt="iPhone 14 Pro - Mặt trước">
                    </div>
                    <div class="product-detail-thumbnail" data-image="https://via.placeholder.com/400x400/2563eb/ffffff">
                        <img src="https://via.placeholder.com/100x100/2563eb/ffffff" alt="iPhone 14 Pro - Mặt sau">
                    </div>
                    <div class="product-detail-thumbnail" data-image="https://via.placeholder.com/400x400/64748b/ffffff">
                        <img src="https://via.placeholder.com/100x100/64748b/ffffff" alt="iPhone 14 Pro - Mặt bên">
                    </div>
                    <div class="product-detail-thumbnail" data-image="https://via.placeholder.com/400x400/1e293b/ffffff">
                        <img src="https://via.placeholder.com/100x100/1e293b/ffffff" alt="iPhone 14 Pro - Camera">
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-detail-info">
                <h1 class="product-detail-name">iPhone 14 Pro 128GB</h1>
                <div class="product-detail-rating">
                    <div class="product-detail-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <div class="product-detail-review-count">(128 đánh giá)</div>
                </div>
                <div class="product-detail-price">
                    24.990.000₫
                    <span class="product-detail-old-price">26.990.000₫</span>
                </div>
                <p class="product-detail-description">
                    iPhone 14 Pro - sự đột phá trong thiết kế với Dynamic Island, cảm biến camera 48MP và chip A16 Bionic
                    mạnh mẽ. Trải nghiệm công nghệ hàng đầu với màn hình Super Retina XDR Always-On và tính năng an toàn
                    quan trọng.
                </p>

                <div class="product-detail-specs">
                    <h3 class="product-detail-specs-title">Thông số nổi bật</h3>
                    <div class="product-detail-specs-list">
                        <div class="product-detail-spec-item">
                            <span class="product-detail-spec-label">Màn hình:</span>
                            <span class="product-detail-spec-value">6.1" Super Retina XDR</span>
                        </div>
                        <div class="product-detail-spec-item">
                            <span class="product-detail-spec-label">Chip:</span>
                            <span class="product-detail-spec-value">A16 Bionic</span>
                        </div>
                        <div class="product-detail-spec-item">
                            <span class="product-detail-spec-label">RAM:</span>
                            <span class="product-detail-spec-value">6GB</span>
                        </div>
                        <div class="product-detail-spec-item">
                            <span class="product-detail-spec-label">Bộ nhớ:</span>
                            <span class="product-detail-spec-value">128GB</span>
                        </div>
                        <div class="product-detail-spec-item">
                            <span class="product-detail-spec-label">Camera sau:</span>
                            <span class="product-detail-spec-value">48MP + 12MP + 12MP</span>
                        </div>
                        <div class="product-detail-spec-item">
                            <span class="product-detail-spec-label">Camera trước:</span>
                            <span class="product-detail-spec-value">12MP</span>
                        </div>
                        <div class="product-detail-spec-item">
                            <span class="product-detail-spec-label">Pin:</span>
                            <span class="product-detail-spec-value">3200 mAh</span>
                        </div>
                        <div class="product-detail-spec-item">
                            <span class="product-detail-spec-label">HĐH:</span>
                            <span class="product-detail-spec-value">iOS 16</span>
                        </div>
                    </div>
                </div>

                <div class="product-detail-actions">
                    <button class="btn btn-primary">
                        <i class="fas fa-shopping-cart"></i>
                        Thêm vào giỏ hàng
                    </button>
                    <button class="btn btn-outline">
                        <i class="fas fa-bolt"></i>
                        Mua ngay
                    </button>
                </div>

                <div class="product-detail-features">
                    <div class="product-detail-feature">
                        <div class="product-detail-feature-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <div class="product-detail-feature-text">
                            <div>Giao hàng miễn phí</div>
                            <small>Cho đơn từ 500k</small>
                        </div>
                    </div>
                    <div class="product-detail-feature">
                        <div class="product-detail-feature-icon">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                        <div class="product-detail-feature-text">
                            <div>Đổi trả trong 30 ngày</div>
                            <small>Nếu có lỗi từ NSX</small>
                        </div>
                    </div>
                    <div class="product-detail-feature">
                        <div class="product-detail-feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="product-detail-feature-text">
                            <div>Bảo hành 12 tháng</div>
                            <small>Tại trung tâm bảo hành</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Tabs -->
        <div class="product-detail-tabs">
            <div class="product-detail-tab-headers">
                <div class="product-detail-tab-header active" data-tab="description">Mô tả sản phẩm</div>
                <div class="product-detail-tab-header" data-tab="specs">Thông số kỹ thuật</div>
                <div class="product-detail-tab-header" data-tab="reviews">Đánh giá (128)</div>
            </div>
            <div class="product-detail-tab-content">
                <div class="product-detail-tab-pane active" id="description">
                    <h3>iPhone 14 Pro - Đột phá trong từng chi tiết</h3>
                    <p>iPhone 14 Pro không chỉ là một chiếc điện thoại, mà là một kiệt tác công nghệ với những tính năng đột
                        phá chưa từng có trên smartphone.</p>

                    <h4>Dynamic Island - Tương tác mới đầy sáng tạo</h4>
                    <p>Dynamic Island biến phần notch thành một khu vực tương tác sống động, hiển thị thông báo, hoạt động
                        đang diễn ra và nhiều hơn thế.</p>

                    <h4>Camera 48MP - Chuyên nghiệp trong từng khung hình</h4>
                    <p>Lần đầu tiên trên iPhone, cảm biến camera chính 48MP với công nghệ pixel binning cho chất lượng hình
                        ảnh vượt trội trong mọi điều kiện ánh sáng.</p>

                    <h4>Chip A16 Bionic - Hiệu năng đỉnh cao</h4>
                    <p>Con chip mạnh mẽ nhất từ trước đến nay trên smartphone, mang đến trải nghiệm mượt mà trong mọi tác vụ
                        từ giải trí đến làm việc chuyên nghiệp.</p>
                </div>

                <div class="product-detail-tab-pane" id="specs">
                    <table class="product-detail-specs-table">
                        <tr>
                            <td>Màn hình</td>
                            <td>6.1 inch, Super Retina XDR, Always-On, 2556x1179 pixels</td>
                        </tr>
                        <tr>
                            <td>Chip</td>
                            <td>Apple A16 Bionic (4 nm)</td>
                        </tr>
                        <tr>
                            <td>RAM</td>
                            <td>6GB</td>
                        </tr>
                        <tr>
                            <td>Bộ nhớ trong</td>
                            <td>128GB</td>
                        </tr>
                        <tr>
                            <td>Camera sau</td>
                            <td>48MP (wide) + 12MP (ultrawide) + 12MP (telephoto)</td>
                        </tr>
                        <tr>
                            <td>Camera trước</td>
                            <td>12MP (wide)</td>
                        </tr>
                        <tr>
                            <td>Pin</td>
                            <td>3200 mAh, sạc nhanh 20W, MagSafe, Qi wireless charging</td>
                        </tr>
                        <tr>
                            <td>Hệ điều hành</td>
                            <td>iOS 16</td>
                        </tr>
                        <tr>
                            <td>Kết nối</td>
                            <td>5G, Wi-Fi 6, Bluetooth 5.3, NFC, Lightning</td>
                        </tr>
                        <tr>
                            <td>Kích thước</td>
                            <td>147.5 x 71.5 x 7.9 mm</td>
                        </tr>
                        <tr>
                            <td>Trọng lượng</td>
                            <td>206 g</td>
                        </tr>
                    </table>
                </div>

                <div class="product-detail-tab-pane" id="reviews">
                    <div class="product-detail-reviews">
                        <div class="product-detail-review">
                            <div class="product-detail-review-header">
                                <div class="product-detail-review-author">Nguyễn Văn A</div>
                                <div class="product-detail-review-date">15/03/2023</div>
                            </div>
                            <div class="product-detail-stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p>Sản phẩm tuyệt vời, camera chụp ảnh cực kỳ sắc nét. Dynamic Island rất tiện lợi, pin dùng
                                được cả ngày.</p>
                        </div>

                        <div class="product-detail-review">
                            <div class="product-detail-review-header">
                                <div class="product-detail-review-author">Trần Thị B</div>
                                <div class="product-detail-review-date">10/03/2023</div>
                            </div>
                            <div class="product-detail-stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <p>Máy chạy rất mượt, thiết kế đẹp. Tuy nhiên giá hơi cao so với mặt bằng chung.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <section class="product-detail-related">
            <h2 class="section-title">Sản phẩm liên quan</h2>
            <div class="product-detail-related-grid">
                <!-- Product 1 -->
                <div class="product-card">
                    <div class="product-card-image">
                        <img src="https://via.placeholder.com/200x200" alt="iPhone 14">
                    </div>
                    <div class="product-card-info">
                        <h3 class="product-card-name">iPhone 14 128GB</h3>
                        <div class="product-card-price">19.990.000₫</div>
                        <div class="product-card-actions">
                            <button class="btn btn-outline btn-sm">Chi tiết</button>
                            <button class="btn btn-primary btn-sm">Mua ngay</button>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="product-card">
                    <div class="product-card-image">
                        <img src="https://via.placeholder.com/200x200" alt="iPhone 13 Pro">
                    </div>
                    <div class="product-card-info">
                        <h3 class="product-card-name">iPhone 13 Pro 128GB</h3>
                        <div class="product-card-price">21.990.000₫</div>
                        <div class="product-card-actions">
                            <button class="btn btn-outline btn-sm">Chi tiết</button>
                            <button class="btn btn-primary btn-sm">Mua ngay</button>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="product-card">
                    <div class="product-card-image">
                        <img src="https://via.placeholder.com/200x200" alt="Samsung S23">
                    </div>
                    <div class="product-card-info">
                        <h3 class="product-card-name">Samsung Galaxy S23</h3>
                        <div class="product-card-price">18.990.000₫</div>
                        <div class="product-card-actions">
                            <button class="btn btn-outline btn-sm">Chi tiết</button>
                            <button class="btn btn-primary btn-sm">Mua ngay</button>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="product-card">
                    <div class="product-card-image">
                        <img src="https://via.placeholder.com/200x200" alt="Xiaomi 13">
                    </div>
                    <div class="product-card-info">
                        <h3 class="product-card-name">Xiaomi 13 5G</h3>
                        <div class="product-card-price">15.990.000₫</div>
                        <div class="product-card-actions">
                            <button class="btn btn-outline btn-sm">Chi tiết</button>
                            <button class="btn btn-primary btn-sm">Mua ngay</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection
