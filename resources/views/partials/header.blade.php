<!-- Header -->
<header class="header">
    <div class="container header-container">
        <div class="mobile-toggle">
            <i class="fas fa-bars"></i>
        </div>

        <a href="{{ route('home') }}" class="logo">
            <i class="fas fa-mobile-alt"></i>
            PhoneStore
        </a>

        <ul class="nav-menu">
            <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                <a href="{{ route('home') }}">Trang chủ</a>
            </li>
            <li class="nav-item {{ request()->is('products*') ? 'active' : '' }}">
                <a href="{{ route('products.list') }}">Sản phẩm</a>
            </li>
            <li class="nav-item {{ request()->is('contact') ? 'active' : '' }}">
                <a href="{{ route('contact') }}">Liên hệ</a>
            </li>
        </ul>


        <div class="header-search">
            <form class="search-form">
                <input type="text" class="search-input" placeholder="Tìm kiếm sản phẩm...">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>

        <div class="header-actions">
            <div class="header-action">
                <a href="{{ route('cart') }}">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count">3</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Mobile Search -->
    <div class="mobile-search">
        <form class="search-form">
            <input type="text" class="search-input" placeholder="Tìm kiếm sản phẩm...">
            <button type="submit" class="search-btn">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
</header>
