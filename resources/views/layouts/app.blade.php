<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- các link thư viện khác here ================================================= --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- LightSlider CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/css/lightslider.min.css" />
    <!-- LightSlider JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/js/lightslider.min.js"></script>


    {{-- Tiêu đề trang --}}
    <title>@yield('title', 'Trang chủ - TN-MB')</title>

    <!-- ========================= CSS here ========================= -->
    <link rel="stylesheet" href="{{asset('')}}css/style.css" />
    <link rel="stylesheet" href="{{asset('')}}css/index.css" />
    <link rel="stylesheet" href="{{asset('')}}css/header.css" />
    <link rel="stylesheet" href="{{asset('')}}css/footer.css" />
    <link rel="stylesheet" href="{{asset('')}}css/contact.css" />
    <link rel="stylesheet" href="{{asset('')}}css/product_detail.css" />
    <link rel="stylesheet" href="{{asset('')}}css/product.css" />
     <link rel="stylesheet" href="{{asset('')}}css/cart.css" />
    <link rel="stylesheet" href="{{asset('')}}css/breadcrumb.css" />

</head>
<body>

    {{-- Header / Navbar --}}
    @include('partials.header')

    {{-- Nội dung chính --}}

        @yield('content')


    {{-- Footer --}}
    @include('partials.footer')

    {{-- Script chung --}}
    <script src="{{ asset('js/home.js') }}"></script>
    <script src="{{ asset('js/menu&slider.js') }}"></script>
    <script src="{{ asset('js/product.js') }}"></script>
    <script src="{{ asset('js/product_detail.js') }}"></script>
    <script src="{{ asset('js/contact.js') }}"></script>
    <script src="{{ asset('js/cart.js') }}"></script>
    {{-- @stack('scripts')  --}}
    {{-- Cho phép từng trang thêm JS riêng --}}
</body>
</html>
