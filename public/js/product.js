// Filter toggle functionality
        const filterToggle = document.getElementById('filter-toggle');
        const productFilter = document.getElementById('product-filter');

        filterToggle.addEventListener('click', function() {
            this.classList.toggle('active');
            productFilter.classList.toggle('active');
        });

        // Filter functionality
        document.querySelector('.product-filter-btn').addEventListener('click', function() {
            alert('Bộ lọc đã được áp dụng!');
        });

        // Sort functionality
        document.querySelector('.product-sort-select').addEventListener('change', function() {
            alert('Sắp xếp theo: ' + this.options[this.selectedIndex].text);
        });

        // Pagination functionality
        document.querySelectorAll('.product-pagination-item').forEach(item => {
            item.addEventListener('click', function() {
                if (!this.classList.contains('active')) {
                    document.querySelector('.product-pagination-item.active').classList.remove('active');
                    this.classList.add('active');
                }
            });
        });

        // Close filter when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const isClickInsideFilter = productFilter.contains(event.target);
            const isClickInsideToggle = filterToggle.contains(event.target);
            
            if (window.innerWidth <= 768 && !isClickInsideFilter && !isClickInsideToggle && productFilter.classList.contains('active')) {
                filterToggle.classList.remove('active');
                productFilter.classList.remove('active');
            }
        });