<!doctype html>
<html class="no-js" lang="id">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>@yield('title', 'INS IndoNewsSpecial')</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="manifest" href="site.webmanifest">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('news-assets/img/logo/favicon.ico') }}">

        <!-- CSS here -->
        <link rel="stylesheet" href="{{ asset('news-assets/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('news-assets/css/owl.carousel.min.css') }}">
        <link rel="stylesheet" href="{{ asset('news-assets/css/ticker-style.css') }}">
        <link rel="stylesheet" href="{{ asset('news-assets/css/flaticon.css') }}">
        <link rel="stylesheet" href="{{ asset('news-assets/css/slicknav.css') }}">
        <link rel="stylesheet" href="{{ asset('news-assets/css/animate.min.css') }}">
        <link rel="stylesheet" href="{{ asset('news-assets/css/magnific-popup.css') }}">
        <link rel="stylesheet" href="{{ asset('news-assets/css/fontawesome-all.min.css') }}">
        <link rel="stylesheet" href="{{ asset('news-assets/css/themify-icons.css') }}">
        <link rel="stylesheet" href="{{ asset('news-assets/css/slick.css') }}">
        <link rel="stylesheet" href="{{ asset('news-assets/css/nice-select.css') }}">
        <link rel="stylesheet" href="{{ asset('news-assets/css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('news-assets/css/responsive.css') }}">
        <style>
            /* 1. Warna latar utama footer senada dengan hijau logo */
            .footer-area {
                background-color: #042E2B !important;
                color: #E2E8F0 !important;
            }

            /* 2. Beri bingkai putih membulat di belakang logo agar logo asli tetap terbaca jelas */
            .footer-logo img {
                background-color: #FFFFFF;
                padding: 8px 14px;
                border-radius: 6px;
                max-height: 45px;
                width: auto;
            }

            /* 3. Terangkan judul kolom & daftar link Navigasi */
            .footer-area .footer-tittle h4 {
                color: #FFFFFF !important;
                font-weight: 600;
            }

            .footer-area .footer-tittle ul li a,
            .footer-area .footer-pera p {
                color: #CBD5E1 !important;
                transition: color 0.3s ease;
            }

            /* 4. Efek hover kuning emas sesuai aksen logo */
            .footer-area .footer-tittle ul li a:hover {
                color: #F4B41A !important;
                padding-left: 4px;
            }

            /* 5. Terangkan ikon media sosial */
            .footer-area .footer-social a i {
                color: #FFFFFF !important;
            }

            .footer-area .footer-social a:hover i {
                color: #F4B41A !important;
            }

            /* 6. Bagian paling bawah (Copyright) */
            .footer-bottom-area {
                background-color: #021C1A !important;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            .footer-bottom-area p,
            .footer-bottom-area a {
                color: #94A3B8 !important;
            }

            .footer-bottom-area a:hover {
                color: #F4B41A !important;
            }

            /* Footer Golden Ratio (menu.md) */
            .footer-area {
                background-color: #042E2B !important;
                color: #E2E8F0 !important;
                padding-top: 64px !important;
                padding-bottom: 40px !important;
            }
            .footer-area .footer-tittle h4 {
                color: #FFFFFF !important;
                font-size: 24px !important;
                font-weight: 600 !important;
            }
            .footer-area .footer-tittle ul li a,
            .footer-area .footer-pera p {
                color: #CBD5E1 !important;
                font-size: 15px !important;
                line-height: 1.618 !important;
                transition: color 0.3s ease;
            }
            .footer-area .footer-tittle ul li a:hover {
                color: #F4B41A !important;
                padding-left: 4px;
            }
            .footer-area .footer-social a i {
                color: #FFFFFF !important;
            }
            .footer-area .footer-social a:hover i {
                color: #F4B41A !important;
            }
            .footer-bottom-area {
                background-color: #021C1A !important;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }
            .footer-bottom-area p,
            .footer-bottom-area a {
                color: #94A3B8 !important;
            }
            .footer-bottom-area a:hover {
                color: #F4B41A !important;
            }
        </style>
    </head>
    <body>

        <!-- Header Start -->
        <div class="header-area">
            <div class="main-header">
                <div class="header-top black-bg d-none d-md-block">
                    <div class="container">
                        <div class="col-xl-12">
                            <div class="row d-flex justify-content-between align-items-center">
                                <div class="header-info-left">
                                    <ul>
                                        <li><img src="{{ asset('news-assets/img/icon/header_icon1.png') }}" alt="">INS IndoNewsSpecial</li>
                                        <li><img src="{{ asset('news-assets/img/icon/header_icon1.png') }}" alt="">Berita Terkini Indonesia</li>
                                    </ul>
                                </div>
                                <div class="header-info-right">
                                    <ul class="header-social">
                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="#"><i class="fab fa-pinterest-p"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="header-mid d-none d-md-block">
                    <div class="container">
                        <div class="row d-flex align-items-center">
                            <!-- Logo -->
                            <div class="col-xl-3 col-lg-3 col-md-3">
                                <div class="logo">
                                    <a href="{{ route('home') }}"><img src="{{ asset('news-assets/img/logo/indo-news-special-logo.png') }}" alt="" style="max-height: 70px; max-width: 100%; object-fit: contain; width: auto; height: auto;"></a>
                                </div>
                            </div>
                            <div class="col-xl-9 col-lg-9 col-md-9">
                                <div class="header-banner f-right">
                                    <img src="{{ asset('news-assets/img/hero/header_card.jpg') }}" alt="" style="max-height: 70px; max-width: 100%; object-fit: contain; width: auto; height: auto;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="header-bottom header-sticky">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-xl-10 col-lg-10 col-md-12 header-flex">
                                <!-- sticky -->
                                <div class="sticky-logo">
                                    <a href="{{ route('home') }}"><img src="{{ asset('news-assets/img/logo/indo-news-special-logo.png') }}" alt="" style="max-height: 50px; max-width: 100%; object-fit: contain; width: auto; height: auto;"></a>
                                </div>
                                <!-- Main-menu -->
                                <div class="main-menu d-none d-md-block">
                                    <nav>
                                        <ul id="navigation">
                                            <!-- Menu Utama (Kiri) -->
                                            <li><a href="{{ route('home') }}">Home</a></li>
                                            <li><a href="{{ route('news.index') }}">Kategori</a></li>
                                            <li><a href="{{ route('tentang-kami') }}">Tentang Kami</a></li>
                                            <li><a href="{{ route('news.index') }}">Berita Terbaru</a></li>
                                            <li><a href="{{ route('kontak') }}">Kontak</a></li>
                                            <!-- Menu Membership & Autentikasi (Kanan) -->
                                            <li><a href="{{ route('membership.index') }}">Membership</a></li>
                                            <li><a href="{{ route('admin.index') }}">Admin</a></li>
                                            @auth
                                                <li>
                                                    <span style="color: #CBD5E1;">{{ auth()->user()->name }}</span>
                                                    <a href="{{ route('account') }}">Dashboard</a>
                                                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        <button type="submit" class="nav-link">Logout</button>
                                                    </form>
                                                </li>
                                            @else
                                                <li><a href="{{ route('login') }}">Login</a></li>
                                                <li><a href="{{ route('register') }}">Register</a></li>
                                            @endauth
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-2 col-md-4">
                                <div class="header-right-btn f-right d-none d-lg-block">
                                    <i class="fas fa-search special-tag"></i>
                                    <div class="search-box">
                                        <form action="#">
                                            <input type="text" placeholder="Search">
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- Mobile Menu -->
                            <div class="col-12">
                                <div class="mobile_menu d-block d-md-none"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Header End -->

        <main>
            @yield('content')
        </main>

        <footer>
            <!-- Footer Start-->
            <div class="footer-area footer-padding fix">
                <div class="container">
                    <div class="row d-flex justify-content-between">
                        <!-- Kolom 1: Identitas Merek (col-xl-5 - 38.2%) -->
                        <div class="col-xl-5 col-lg-5 col-md-12">
                            <div class="single-footer-caption" style="border-radius: 8px; background: #021C1A; padding: 20px; border: 1px solid rgba(255,255,255,0.1);">
                                <div class="single-footer-caption">
                                    <!-- logo -->
                                    <div class="footer-logo" style="margin-bottom: 20px;">
                                        <a href="{{ route('home') }}"><img src="{{ asset('news-assets/img/logo/indo-news-special-logo.png') }}" alt="" style="background-color: #FFFFFF; padding: 8px 14px; border-radius: 6px; max-height: 45px; width: auto;"></a>
                                    </div>
                                    <div class="footer-tittle">
                                        <div class="footer-pera">
                                            <p style="color: #CBD5E1;">INS IndoNewsSpecial — Situs berita terpercaya dengan akses artikel premium melalui membership berbayar.</p>
                                        </div>
                                    </div>
                                    <!-- social -->
                                    <div class="footer-social" style="margin-top: 20px;">
                                        <a href="#" style="color: #FFFFFF; margin-right: 12px;"><i class="fab fa-twitter"></i></a>
                                        <a href="#" style="color: #FFFFFF; margin-right: 12px;"><i class="fab fa-instagram"></i></a>
                                        <a href="#" style="color: #FFFFFF;"><i class="fab fa-pinterest-p"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Kolom 2: Navigasi (col-xl-3 - 23.6%) -->
                        <div class="col-xl-3 col-lg-3 col-md-12">
                            <div class="single-footer-caption mt-60">
                                <div class="footer-tittle">
                                    <h4 style="color: #FFFFFF; font-weight: 600;">Navigasi</h4>
                                    <ul>
                                        <li><a href="{{ route('home') }}" style="color: #CBD5E1;">Home</a></li>
                                        <li><a href="{{ route('news.index') }}" style="color: #CBD5E1;">Kategori</a></li>
                                        <li><a href="{{ route('tentang-kami') }}" style="color: #CBD5E1;">Tentang Kami</a></li>
                                        <li><a href="{{ route('news.index') }}" style="color: #CBD5E1;">Berita Terbaru</a></li>
                                        <li><a href="{{ route('kontak') }}" style="color: #CBD5E1;">Kontak</a></li>
                                        <li><a href="{{ route('membership.index') }}" style="color: #CBD5E1;">Membership</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- Kolom 3: Tentang & Informasi (col-xl-4 - 38.2%) -->
                        <div class="col-xl-4 col-lg-4 col-md-12">
                            <div class="single-footer-caption mb-50 mt-60">
                                <div class="footer-tittle">
                                    <h4 style="color: #FFFFFF; font-weight: 600;">Tentang INS IndoNewsSpecial</h4>
                                    <p style="color: #CBD5E1;">INS IndoNewsSpecial menyediakan berita terbaru dan artikel premium bagi member aktif. Portal berita modern dengan sistem membership berbayar untuk akses konten eksklusif.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- footer-bottom aera -->
            <div class="footer-bottom-area" style="background-color: #021C1A; border-top: 1px solid rgba(255, 255, 255, 0.1);">
                <div class="container">
                    <div class="footer-border">
                        <div class="row d-flex align-items-center justify-content-between">
                            <div class="col-lg-6">
                                <div class="footer-copy-right">
                                    <p style="color: #94A3B8;">Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | INS IndoNewsSpecial</p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="footer-menu f-right">
                                    <ul>
                                        <li><a href="#" style="color: #94A3B8;">Kebijakan Privasi</a></li>
                                        <li><a href="#" style="color: #94A3B8;">Syarat Penggunaan</a></li>
                                        <li><a href="#" style="color: #94A3B8;">Kontak</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End-->
        </footer>

        <!-- JS here -->
        <!-- All JS Custom Plugins Link Here here -->
        <script src="{{ asset('news-assets/js/vendor/modernizr-3.5.0.min.js') }}"></script>
        <!-- Jquery, Popper, Bootstrap -->
        <script src="{{ asset('news-assets/js/vendor/jquery-1.12.4.min.js') }}"></script>
        <script src="{{ asset('news-assets/js/popper.min.js') }}"></script>
        <script src="{{ asset('news-assets/js/bootstrap.min.js') }}"></script>
        <!-- Jquery Mobile Menu -->
        <script src="{{ asset('news-assets/js/jquery.slicknav.min.js') }}"></script>
        <!-- Jquery Slick , Owl-Carousel Plugins -->
        <script src="{{ asset('news-assets/js/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('news-assets/js/slick.min.js') }}"></script>
        <!-- Date Picker -->
        <script src="{{ asset('news-assets/js/gijgo.min.js') }}"></script>
        <!-- One Page, Animated-HeadLin -->
        <script src="{{ asset('news-assets/js/wow.min.js') }}"></script>
        <script src="{{ asset('news-assets/js/animated.headline.js') }}"></script>
        <script src="{{ asset('news-assets/js/jquery.magnific-popup.js') }}"></script>
        <!-- Breaking New Pluging -->
        <script src="{{ asset('news-assets/js/jquery.ticker.js') }}"></script>
        <script src="{{ asset('news-assets/js/site.js') }}"></script>
        <!-- Scrollup, nice-select, sticky -->
        <script src="{{ asset('news-assets/js/jquery.scrollUp.min.js') }}"></script>
        <script src="{{ asset('news-assets/js/jquery.nice-select.min.js') }}"></script>
        <script src="{{ asset('news-assets/js/jquery.sticky.js') }}"></script>
        <!-- Jquery Plugins, main Jquery -->
        <script src="{{ asset('news-assets/js/plugins.js') }}"></script>
        <script src="{{ asset('news-assets/js/main.js') }}"></script>

    </body>
</html>