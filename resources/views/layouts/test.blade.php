<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

    <!-- title -->
    <title>Fruitkha - OMAR</title>

    <!-- favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}">
    <!-- Plugins -->
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.min.css') }}">


    <!-- Main style -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<style>
    /* Ensure proper layout */
    html, body {
        height: 100%;
    }

    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .main-wrapper {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .page-content {
        flex: 1;
        margin-top: 50px;
        min-height: 60vh; /* Ensure minimum content height */
    }

    /* Footer styling */
    .footer-area {
        display: block !important;
        visibility: visible !important;
        position: relative;
        clear: both;
        margin-top: auto;
        background-color: #051922 !important;
        padding: 50px 0 20px !important;
        color: #ffffff !important;
    }

    .footer-area .widget-title {
        color: #ffffff !important;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .footer-area p,
    .footer-area li,
    .footer-area a {
        color: #cccccc !important;
        text-decoration: none;
    }

    .footer-area a:hover {
        color: #ffffff !important;
    }

    .footer-area ul {
        list-style: none;
        padding-left: 0;
    }

    .footer-area ul li {
        margin-bottom: 8px;
    }

    /* Copyright styling */
    .copyright {
        display: block !important;
        visibility: visible !important;
        background-color: #041119 !important;
        padding: 20px 0 !important;
        color: #ffffff !important;
        border-top: 1px solid #333;
    }

    .copyright p,
    .copyright a {
        color: #cccccc !important;
        margin: 0;
    }

    .copyright a:hover {
        color: #ffffff !important;
    }

    /* Social icons */
    .social-icons ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        justify-content: flex-end;
    }

    .social-icons li {
        margin-left: 10px;
    }

    .social-icons a {
        display: inline-block;
        width: 35px;
        height: 35px;
        background-color: #333;
        color: #fff !important;
        text-align: center;
        line-height: 35px;
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .social-icons a:hover {
        background-color: #e67e22;
        transform: translateY(-2px);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .footer-area {
            padding: 30px 0 15px !important;
        }

        .footer-area .col-lg-3 {
            margin-bottom: 30px;
        }

        .social-icons ul {
            justify-content: center;
            margin-top: 20px;
        }

        .copyright .text-right {
            text-align: center !important;
        }
    }
</style>

</head>

<body>

    <!-- PreLoader -->
    <div class="loader">
        <div class="loader-inner">
            <div class="circle"></div>
        </div>
    </div>
    <!-- PreLoader Ends-->

    <div class="main-wrapper">
        <!-- Header -->
        <div class="top-header-area" id="sticker">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-sm-12 text-center">
                        <div class="main-menu-wrap">
                            <!-- Logo -->
                            <div class="site-logo">
                                <a href="/">
                                    <img src="{{ asset('assets/img/logo.png') }}" alt="">
                                </a>
                            </div>
                            <!-- Logo -->

                            <!-- Menu -->
                            <nav class="main-menu" dir="rtl">
                                <ul>
                                    <li class="current-list-item"><a href="/">الرئيسيه</a></li>
                                    <li><a href="{{ route('products') }}">المنتجات</a></li>
                                    <li><a href="/category">الاقسام</a></li>
                                    <li><a href="/add_product">أضافه منتج</a></li>
                                    <li><a href="/reviews"> أراء العملاء</a></li>

                                    @guest
                                        @if (Route::has('login'))
                                            <li><a href="{{ route('login') }}">تسجيل دخول </a></li>
                                        @endif
                                        @if (Route::has('register'))
                                            <li><a href="{{ route('register') }}">مستخدم</a></li>
                                        @endif
                                    @else
                                        <li><a href="#">{{ Auth::user()->name }}</a></li>
                                        <li>
                                            <a href="{{ route('logout') }}"
                                                onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                                تسجيل خروج
                                            </a>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                @csrf
                                            </form>
                                        </li>
                                    @endguest

                                    <li>
                                        <div class="header-icons">
                                            <a class="shopping-cart" href="cart.html"><i class="fas fa-shopping-cart"></i></a>
                                            <a class="mobile-hide search-bar-icon" href="#"><i class="fas fa-search"></i></a>
                                        </div>
                                    </li>
                                </ul>
                            </nav>
                            <a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
                            <div class="mobile-menu"></div>
                            <!-- Menu end -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End header -->

        <!-- Search area -->
        <div class="search-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <span class="close-btn"><i class="fas fa-window-close"></i></span>
                        <div class="search-bar">
                            <div class="search-bar-tablecell">
                                <h3>البحث عن منتجاتنا</h3>
                                <form action="/search" method="post">
                                    @csrf
                                    <input type="text" name="search_key" placeholder="بحث عن منتج">
                                    <button type="submit">بحث <i class="fas fa-search"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End search area -->

        <div class="page-content">
            @yield('content')
        </div>
    </div>

    <!-- Footer -->
    <div class="footer-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box about-widget">
                        <h2 class="widget-title">About us</h2>
                        <p>Ut enim ad minim veniam perspiciatis unde omnis iste natus error sit voluptatem accusantium
                            doloremque laudantium.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box get-in-touch">
                        <h2 class="widget-title">Get in Touch</h2>
                        <ul>
                            <li>34/8, East Hukupara, Gifirtok, Sadan.</li>
                            <li>support@fruitkha.com</li>
                            <li>+00 111 222 3333</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box pages">
                        <h2 class="widget-title">الصفحات</h2>
                        <ul>
                            <li><a href="/">الرئيسيه</a></li>
                            <li><a href="/product">المنتجات</a></li>
                            <li><a href="/category">الاقسام</a></li>
                            <li><a href="/add_product">أضافه منتج</a></li>
                            <li><a href="/">من نحن</a></li>
                            <li><a href="contact.html">تواصل معنا</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-box subscribe">
                        <h2 class="widget-title">Subscribe</h2>
                        <p>Subscribe to our mailing list to get the latest updates.</p>
                        <form action="index.html">
                            <input type="email" placeholder="Email">
                            <button type="submit"><i class="fas fa-paper-plane"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End footer -->

    <!-- Copyright -->
    <div class="copyright">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <p>حقوق الملكيه محفوظه &copy; 2025 - <a href="https://github.com/omarazoz">عمر عبدالعزيز</a></p>
                </div>
                <div class="col-lg-6 text-right col-md-12">
                    <div class="social-icons">
                        <ul>
                            <li><a href="https://www.facebook.com/share/19UyLcHNmV/" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="https://github.com/omarazoz" target="_blank"><i class="fab fa-github"></i></a></li>
                            <li><a href="https://www.linkedin.com/in/omar-abdel-aziz-5146a81a2" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End copyright -->

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <!-- Bootstrap -->
    <script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>

    <!-- Other plugins -->
    <script src="{{ asset('assets/js/jquery.countdown.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.isotope-3.0.6.min.js') }}"></script>
    <script src="{{ asset('assets/js/waypoints.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.meanmenu.min.js') }}"></script>
    <script src="{{ asset('assets/js/slick.min.js') }}"></script>

    <!-- Page specific scripts -->
    @stack('scripts')

    <script>
    $(window).on('load', function () {
        $(".loader").fadeOut("slow");
    });

    // Debug: Check if footer is loaded
    $(document).ready(function() {
        console.log('Footer elements found:', $('.footer-area').length);
        console.log('Copyright elements found:', $('.copyright').length);
    });
    </script>

</body>
</html>
