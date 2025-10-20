// Product image gallery
        document.querySelectorAll('.product-detail-thumbnail').forEach(thumb => {
            thumb.addEventListener('click', function() {
                // Update main image
                const mainImage = document.getElementById('product-detail-main-img');
                mainImage.src = this.getAttribute('data-image');
                
                // Update active thumbnail
                document.querySelector('.product-detail-thumbnail.active').classList.remove('active');
                this.classList.add('active');
            });
        });

        // Product tabs
        document.querySelectorAll('.product-detail-tab-header').forEach(tab => {
            tab.addEventListener('click', function() {
                const tabId = this.getAttribute('data-tab');
                
                // Update active tab header
                document.querySelector('.product-detail-tab-header.active').classList.remove('active');
                this.classList.add('active');
                
                // Update active tab content
                document.querySelector('.product-detail-tab-pane.active').classList.remove('active');
                document.getElementById(tabId).classList.add('active');
            });
        });

        // Add to cart functionality
        document.querySelector('.btn-primary').addEventListener('click', function() {
            alert('Sản phẩm đã được thêm vào giỏ hàng!');
        });

        // Buy now functionality
        document.querySelector('.btn-outline').addEventListener('click', function() {
            alert('Chuyển hướng đến trang thanh toán!');
        });