<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

```
DA_ĐT
├─ .editorconfig
├─ app
│  ├─ Http
│  │  └─ Controllers
│  │     └─ Controller.php
│  ├─ Models
│  │  └─ User.php
│  └─ Providers
│     └─ AppServiceProvider.php
├─ artisan
├─ bootstrap
│  ├─ app.php
│  ├─ cache
│  │  ├─ packages.php
│  │  └─ services.php
│  └─ providers.php
├─ composer.json
├─ composer.lock
├─ config
│  ├─ app.php
│  ├─ auth.php
│  ├─ cache.php
│  ├─ database.php
│  ├─ filesystems.php
│  ├─ logging.php
│  ├─ mail.php
│  ├─ queue.php
│  ├─ services.php
│  └─ session.php
├─ database
│  ├─ database.sqlite
│  ├─ factories
│  │  └─ UserFactory.php
│  ├─ migrations
│  │  ├─ 0001_01_01_000000_create_users_table.php
│  │  ├─ 0001_01_01_000001_create_cache_table.php
│  │  └─ 0001_01_01_000002_create_jobs_table.php
│  └─ seeders
│     └─ DatabaseSeeder.php
├─ package.json
├─ phpunit.xml
├─ public
│  ├─ .editorconfig
│  ├─ .htaccess
│  ├─ css
│  │  ├─ breadcrumb.css
│  │  ├─ contact.css
│  │  ├─ footer.css
│  │  ├─ header.css
│  │  ├─ index.css
│  │  ├─ product_detail.css
│  │  └─ style.css
│  ├─ favicon.ico
│  ├─ img
│  │  ├─ 5.webp
│  │  ├─ 7.webp
│  │  ├─ anh1.jpg
│  │  ├─ anh2.jpg
│  │  ├─ anh3.jpg
│  │  ├─ avt1.jpg
│  │  ├─ avt2.jpg
│  │  ├─ baner.jpg
│  │  ├─ banner-web-a51-2.png
│  │  ├─ bb1.jpg
│  │  ├─ bb2.jpg
│  │  ├─ bb23.jpeg
│  │  ├─ bv1.jpg
│  │  ├─ bv3.jpg
│  │  ├─ bv4.jpg
│  │  ├─ bvdau.webp
│  │  ├─ danman.jpg
│  │  ├─ fpt.png
│  │  ├─ giado.jpg
│  │  ├─ màn.jpg
│  │  ├─ neko.jpg
│  │  ├─ opdt.jpg
│  │  ├─ pin.jpg
│  │  ├─ tainghe.jpg
│  │  ├─ tuinc.jpg
│  │  └─ zalo.webp
│  ├─ index.php
│  ├─ js
│  └─ robots.txt
├─ README.md
├─ resources
│  ├─ css
│  │  └─ app.css
│  ├─ js
│  │  ├─ app.js
│  │  └─ bootstrap.js
│  └─ views
│     ├─ admin
│     │  ├─ dashboard.blade.php
│     │  └─ products
│     ├─ errors
│     ├─ layouts
│     │  ├─ admin.blade.php
│     │  └─ app.blade.php
│     ├─ pages
│     │  ├─ contact.blade.php
│     │  ├─ home.blade.php
│     │  └─ products
│     │     ├─ product.blade.php
│     │     └─ productdetail.blade.php
│     ├─ partials
│     │  ├─ banner.blade.php
│     │  ├─ footer.blade.php
│     │  └─ header.blade.php
│     └─ welcome.blade.php
├─ routes
│  ├─ console.php
│  └─ web.php
├─ storage
│  ├─ app
│  │  ├─ private
│  │  └─ public
│  ├─ framework
│  │  ├─ cache
│  │  │  └─ data
│  │  ├─ sessions
│  │  ├─ testing
│  │  └─ views
│  │     ├─ 03cb7db311f15ab2ee1378125b34b763.php
│  │     ├─ 1e7773322346eb24191ca749f1e0e230.php
│  │     ├─ 24b58e719e560fc040a9256abacd6c37.php
│  │     ├─ 55067ccf35096ec67b46fa8a580748ba.php
│  │     ├─ 6871d2bf0dedbacb61d8b70d575f3dcf.php
│  │     ├─ 6b656b63b0ca45518e87f27208675a48.php
│  │     ├─ c529c8ef4ff86a800a5a132ee3fbb983.php
│  │     ├─ e20b9f2322dabe9110ff74e1701eb716.php
│  │     ├─ e2ca0e7b69c1e7e6de20572a57f8ecbd.php
│  │     └─ fc55c89daf839df2cd35eb67234ce6ea.php
│  └─ logs
├─ tests
│  ├─ Feature
│  │  └─ ExampleTest.php
│  ├─ TestCase.php
│  └─ Unit
│     └─ ExampleTest.php
└─ vite.config.js

```