<!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>Về chúng tôi</h3>
                    <p>PhoneStore - Hệ thống bán lẻ điện thoại chính hãng uy tín hàng đầu Việt Nam.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="footer-col">
                    <h3>Danh mục</h3>
                    <ul class="footer-links">
                        <li><a href="#">iPhone</a></li>
                        <li><a href="#">Samsung</a></li>
                        <li><a href="#">Xiaomi</a></li>
                        <li><a href="#">Oppo</a></li>
                        <li><a href="#">Realme</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>Hỗ trợ</h3>
                    <ul class="footer-links">
                        <li><a href="#">Trung tâm bảo hành</a></li>
                        <li><a href="#">Hướng dẫn mua hàng</a></li>
                        <li><a href="#">Thanh toán & giao hàng</a></li>
                        <li><a href="#">Chính sách bảo mật</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>Liên hệ</h3>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>123 Nguyễn Văn Linh, Quận 7, TP.HCM</span>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <span>1900 1234</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>support@phonestore.vn</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2023 PhoneStore. Tất cả các quyền được bảo lưu.</p>
            </div>
        </div>
    </footer>


    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-toggle').addEventListener('click', function () {
            document.querySelector('.nav-menu').classList.toggle('active');
        });

        // Banner slider
        const slides = document.querySelectorAll('.banner-slide');
        const dots = document.querySelectorAll('.banner-dot');
        let currentSlide = 0;

        function showSlide(n) {
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            currentSlide = (n + slides.length) % slides.length;

            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }

        // Auto slide
        setInterval(() => {
            showSlide(currentSlide + 1);
        }, 5000);

        // Dot click events
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showSlide(index);
            });
        });
    </script>


    <!-- js thanh tìm kiếm có thể xóa -->
    <script>

        // Search functionality
        document.querySelectorAll('.search-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const searchTerm = this.querySelector('.search-input').value;
                if (searchTerm.trim()) {
                    alert(`Đang tìm kiếm: ${searchTerm}`);
                    // Trong thực tế, bạn sẽ chuyển hướng đến trang tìm kiếm
                    // hoặc thực hiện AJAX request
                }
            });
        });

        // Close menu when clicking on a link (mobile)
        document.querySelectorAll('.nav-item a').forEach(link => {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 768) {
                    document.querySelector('.nav-menu').classList.remove('active');
                }
            });
        });
    </script>


    <!-- js thư viện lướt -->
    <script>
        $(document).ready(function () {
            $("#category-slider").lightSlider({
                item: 5,              // số item hiển thị cùng lúc
                loop: true,           // chạy vòng lặp
                slideMove: 1,         // số item lướt mỗi lần
                auto: true,           // tự động chạy
                pause: 3000,          // thời gian dừng giữa mỗi slide
                responsive: [
                    {
                        breakpoint: 992,
                        settings: { item: 3 }
                    },
                    {
                        breakpoint: 768,
                        settings: { item: 2 }
                    },
                    {
                        breakpoint: 576,
                        settings: { item: 1 }
                    }
                ]
            });
        });
    </script>
