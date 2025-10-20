// Mobile menu toggle
document.querySelector(".mobile-toggle").addEventListener("click", function () {
    document.querySelector(".nav-menu").classList.toggle("active");
});

// Banner slider
const slides = document.querySelectorAll(".banner-slide");
const dots = document.querySelectorAll(".banner-dot");
let currentSlide = 0;

function showSlide(n) {
    slides.forEach((slide) => slide.classList.remove("active"));
    dots.forEach((dot) => dot.classList.remove("active"));

    currentSlide = (n + slides.length) % slides.length;

    slides[currentSlide].classList.add("active");
    dots[currentSlide].classList.add("active");
}

// Auto slide
setInterval(() => {
    showSlide(currentSlide + 1);
}, 5000);

// Dot click events
dots.forEach((dot, index) => {
    dot.addEventListener("click", () => {
        showSlide(index);
    });
});

// js thư viện lướt
$(document).ready(function () {
    $("#category-slider").lightSlider({
        item: 5, // số item hiển thị cùng lúc
        loop: true, // chạy vòng lặp
        slideMove: 1, // số item lướt mỗi lần
        auto: true, // tự động chạy
        pause: 3000, // thời gian dừng giữa mỗi slide
        responsive: [
            {
                breakpoint: 992,
                settings: { item: 3 },
            },
            {
                breakpoint: 768,
                settings: { item: 2 },
            },
            {
                breakpoint: 576,
                settings: { item: 1 },
            },
        ],
    });
});

// js thanh tìm kiếm có thể xóa
// Search functionality
document.querySelectorAll(".search-form").forEach((form) => {
    form.addEventListener("submit", function (e) {
        e.preventDefault();
        const searchTerm = this.querySelector(".search-input").value;
        if (searchTerm.trim()) {
            alert(`Đang tìm kiếm: ${searchTerm}`);
            // Trong thực tế, bạn sẽ chuyển hướng đến trang tìm kiếm
            // hoặc thực hiện AJAX request
        }
    });
});

// Close menu when clicking on a link (mobile)
document.querySelectorAll(".nav-item a").forEach((link) => {
    link.addEventListener("click", function () {
        if (window.innerWidth <= 768) {
            document.querySelector(".nav-menu").classList.remove("active");
        }
    });
});
