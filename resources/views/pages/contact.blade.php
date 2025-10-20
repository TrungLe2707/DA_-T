@extends('layouts.app')

@section('title', 'Trang chủ')



@section('content')

<!-- Breadcrumb -->
    <section class="breadcrumb">
        <div class="container">
            <ul class="breadcrumb-list">
                <li class="breadcrumb-item"><a href="index.html">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="products.html">Liên hệ</a></li>
            </ul>
        </div>
    </section>


<!-- Contact Hero -->
    <section class="contact-hero">
        <div class="container">
            <h1 class="contact-hero-title">Liên hệ với chúng tôi</h1>
            <p class="contact-hero-subtitle">Chúng tôi luôn sẵn sàng hỗ trợ và giải đáp mọi thắc mắc của quý khách hàng. Hãy liên hệ ngay để được tư vấn tốt nhất.</p>
        </div>
    </section>

    <!-- Contact Page -->
    <div class="container">
        <div class="contact-page">
            <!-- Contact Form -->
            <div class="contact-form-container">
                <h2 class="contact-form-title">Gửi tin nhắn cho chúng tôi</h2>
                <form class="contact-form" id="contact-form">
                    <div class="contact-form-group">
                        <label for="contact-name" class="contact-form-label">Họ và tên *</label>
                        <input type="text" id="contact-name" class="contact-form-input" placeholder="Nhập họ và tên của bạn" required>
                    </div>

                    <div class="contact-form-group">
                        <label for="contact-email" class="contact-form-label">Email *</label>
                        <input type="email" id="contact-email" class="contact-form-input" placeholder="Nhập địa chỉ email" required>
                    </div>

                    <div class="contact-form-group">
                        <label for="contact-phone" class="contact-form-label">Số điện thoại</label>
                        <input type="tel" id="contact-phone" class="contact-form-input" placeholder="Nhập số điện thoại">
                    </div>

                    <div class="contact-form-group">
                        <label for="contact-subject" class="contact-form-label">Chủ đề</label>
                        <input type="text" id="contact-subject" class="contact-form-input" placeholder="Nhập chủ đề liên hệ">
                    </div>

                    <div class="contact-form-group">
                        <label for="contact-message" class="contact-form-label">Nội dung *</label>
                        <textarea id="contact-message" class="contact-form-textarea" placeholder="Nhập nội dung tin nhắn của bạn" required></textarea>
                    </div>

                    <button type="submit" class="contact-form-submit">
                        <i class="fas fa-paper-plane"></i>
                        Gửi tin nhắn
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="contact-info-container">
                <h2 class="contact-info-title">Thông tin liên hệ</h2>

                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-info-content">
                            <h3>Địa chỉ cửa hàng</h3>
                            <p>123 Nguyễn Văn Linh, Phường Tân Phong, Quận 7, TP. Hồ Chí Minh</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="contact-info-content">
                            <h3>Số điện thoại</h3>
                            <p>1900 1234 (Miễn phí) <br> 028 1234 5678 (Hỗ trợ kỹ thuật)</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-info-content">
                            <h3>Email</h3>
                            <p>support@phonestore.vn <br> sales@phonestore.vn</p>
                        </div>
                    </div>
                </div>

                <div class="contact-hours">
                    <h3 class="contact-hours-title">Giờ làm việc</h3>
                    <div class="contact-hours-list">
                        <div class="contact-hours-item">
                            <span class="contact-hours-day">Thứ 2 - Thứ 6</span>
                            <span class="contact-hours-time">8:00 - 21:00</span>
                        </div>
                        <div class="contact-hours-item">
                            <span class="contact-hours-day">Thứ 7</span>
                            <span class="contact-hours-time">8:00 - 18:00</span>
                        </div>
                        <div class="contact-hours-item">
                            <span class="contact-hours-day">Chủ nhật</span>
                            <span class="contact-hours-time">8:00 - 12:00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Map -->
        <section class="contact-map">
            <h2 class="contact-map-title">Vị trí cửa hàng</h2>
            <div class="contact-map-container">
                <div class="contact-map-placeholder">
                    <i class="fas fa-map-marked-alt"></i>
                    <p>Bản đồ sẽ được hiển thị tại đây</p>
                    <small>Trong ứng dụng thực tế, bạn có thể nhúng Google Maps</small>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="contact-faq">
            <h2 class="contact-faq-title">Câu hỏi thường gặp</h2>
            <div class="contact-faq-list">
                <div class="contact-faq-item">
                    <div class="contact-faq-question">
                        <span>Tôi có thể đổi trả sản phẩm trong bao lâu?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="contact-faq-answer">
                        <p>Chúng tôi chấp nhận đổi trả sản phẩm trong vòng 30 ngày kể từ ngày mua hàng. Sản phẩm phải còn nguyên vẹn, không trầy xước và đầy đủ phụ kiện đi kèm.</p>
                    </div>
                </div>

                <div class="contact-faq-item">
                    <div class="contact-faq-question">
                        <span>Chính sách bảo hành như thế nào?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="contact-faq-answer">
                        <p>Tất cả sản phẩm được bảo hành chính hãng 12 tháng. Trong thời gian bảo hành, chúng tôi sẽ sửa chữa hoặc thay thế miễn phí nếu có lỗi từ nhà sản xuất.</p>
                    </div>
                </div>

                <div class="contact-faq-item">
                    <div class="contact-faq-question">
                        <span>Có hỗ trợ giao hàng toàn quốc không?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="contact-faq-answer">
                        <p>Chúng tôi giao hàng miễn phí toàn quốc cho đơn hàng từ 500.000đ trở lên. Thời gian giao hàng từ 1-3 ngày tùy khu vực.</p>
                    </div>
                </div>

                <div class="contact-faq-item">
                    <div class="contact-faq-question">
                        <span>Tôi có thể mua hàng trả góp không?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="contact-faq-answer">
                        <p>Có, chúng tôi hỗ trợ mua hàng trả góp 0% lãi suất qua thẻ tín dụng của các ngân hàng đối tác. Kỳ hạn trả góp linh hoạt từ 3-12 tháng.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection
