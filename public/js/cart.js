// Quantity controls
const quantityBtns = document.querySelectorAll(".cart-quantity-btn");
if (quantityBtns.length > 0) {
    quantityBtns.forEach((btn) => {
        btn.addEventListener("click", function () {
            const input = this.parentElement.querySelector(".cart-quantity-input");
            let value = parseInt(input.value);

            if (this.classList.contains("increase")) {
                value++;
            } else if (this.classList.contains("decrease") && value > 1) {
                value--;
            }

            input.value = value;
            updateCartTotal();
        });
    });
}

// Remove item from cart
const removeBtns = document.querySelectorAll(".cart-item-remove");
if (removeBtns.length > 0) {
    removeBtns.forEach((btn) => {
        btn.addEventListener("click", function () {
            const cartItem = this.closest(".cart-item");
            cartItem.style.animation = "fadeOut 0.3s ease";

            setTimeout(() => {
                cartItem.remove();
                updateCartCount();
                updateCartTotal();

                if (document.querySelectorAll(".cart-item").length === 0) {
                    showEmptyCart();
                }
            }, 300);
        });
    });
}

// Checkout button
const checkoutBtn = document.getElementById("cart-checkout-btn");
if (checkoutBtn) {
    checkoutBtn.addEventListener("click", function () {
        alert("Chuyển hướng đến trang thanh toán!");
    });
}

// Update cart count
function updateCartCount() {
    const itemCount = document.querySelectorAll(".cart-item").length;
    const count = document.querySelector(".cart-count");
    const badge = document.querySelector(".cart-count-badge");
    if (count && badge) {
        count.textContent = itemCount;
        badge.textContent = `${itemCount} sản phẩm`;
    }
}

// Update cart total
function updateCartTotal() {
    console.log("Cart total updated");
}

// Show empty cart state
function showEmptyCart() {
    const cartItems = document.querySelector(".cart-items");
    if (cartItems) {
        cartItems.innerHTML = `
            <div class="cart-empty">
                <div class="cart-empty-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="cart-empty-title">Giỏ hàng của bạn đang trống</h3>
                <p class="cart-empty-text">Hãy thêm một số sản phẩm vào giỏ hàng để tiếp tục mua sắm.</p>
                <a href="products.html" class="btn btn-primary">
                    <i class="fas fa-shopping-bag"></i>
                    Mua sắm ngay
                </a>
            </div>
        `;
    }
}

// Add CSS animation for fade out
const style = document.createElement("style");
style.textContent = `
    @keyframes fadeOut {
        from { opacity: 1; transform: translateX(0); }
        to { opacity: 0; transform: translateX(-20px); }
    }
`;
document.head.appendChild(style);
