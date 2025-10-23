<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>@yield('title', 'Food4all – Charity ')</title>

    <!--== Favicon ==-->
    <link rel="shortcut icon" href="{{ asset('assets/img/bg remove logo.png') }}" type="image/x-icon" />

    <!--== Google Fonts ==-->
    <link href="https://fonts.googleapis.com/css?family=Yeseva+One:400" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,400i,500,500i,700,700i" rel="stylesheet" />

    <!--== Bootstrap CSS ==-->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <!--== Icofont CSS ==-->
    <link href="{{ asset('assets/css/icofont.css') }}" rel="stylesheet" />
    <!--== ElegantIcons CSS ==-->
    <link href="{{ asset('assets/css/elegantIcons.css') }}" rel="stylesheet" />
    <!--== Animate CSS ==-->
    <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet" />
    <!--== Aos CSS ==-->
    <link href="{{ asset('assets/css/aos.css') }}" rel="stylesheet" />
    <!--== FancyBox CSS ==-->
    <link href="{{ asset('assets/css/jquery.fancybox.min.css') }}" rel="stylesheet" />
    <!--== Slicknav CSS ==-->
    <link href="{{ asset('assets/css/slicknav.css') }}" rel="stylesheet" />
    <!--== Swiper CSS ==-->
    <link href="{{ asset('assets/css/swiper.min.css') }}" rel="stylesheet" />
    <!--== Main Style CSS ==-->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />
</head>


<body>

    <!--wrapper start-->
    <div class="wrapper home-default-wrapper">

        <!--== Start Preloader Content ==-->
        <div class="preloader-wrap">
            <div class="preloader">
                <span class="dot"></span>
                <div class="dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
        <!--== End Preloader Content ==-->

        <!--== Start Header Wrapper ==-->
        <header class="header-area header-default sticky-header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-5 col-sm-3 col-md-3 col-lg-2 pr-0">
                        <div class="header-logo-area">
                            <a href="{{ route('dashboard') }}">
                                <img class="logo-main" src="{{ asset('assets/img/Pink and Red Shapes.jpg') }}"
                                    alt="Logo" />
                                <img class="logo-light" src="{{ asset('assets/img/Pink and Red Shapes.jpg') }}"
                                    alt="Logo" />

                            </a>
                        </div>
                    </div>
                    <div class="col-7 col-sm-9 col-md-9 col-lg-10">
                        <div class="header-align">
                            <div class="header-navigation-area">
                                <ul class="main-menu nav justify-content-center">
                                    <li class="{{ Request::routeIs('dashboard') ? 'active' : '' }}"><a
                                            href="{{ route('dashboard') }}">Home</a></li>
                                    <li class="{{ Request::routeIs('about.index') ? 'active' : '' }}"><a
                                            href="{{ route('about.index') }}">About Us</a></li>
                                    <li class="{{ Request::routeIs('causes.index') ? 'active' : '' }}"><a
                                            href="{{ route('causes.index') }}">Causes Details</a></li>
                                    <li class="{{ Request::routeIs('blog.index') ? 'active' : '' }}"><a
                                            href="{{ route('blog.index') }}">Blog Details</a></li>
                                    <li class="{{ Request::routeIs('contact.index') ? 'active' : '' }}"><a
                                            href="{{ route('contact.index') }}">Contact Us</a></li>

                                    <li class="{{ Request::routeIs('events.index') ? 'active' : '' }}"><a
                                            href="{{ route('events.index') }}">Events</a></li>
                                </ul>
                            </div>

                            <div class="header-action-area">
                                <button class="btn-menu d-xl-none">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </button>
                                <a href="{{ route('login') }}" class="btn-theme btn-gradient btn-slide btn-style">Login
                                    <img class="icon icon-img"
                                        src="{{ asset('assets/img/icons/arrow-line-right2.png') }}" alt="Icon">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!--== End Header Wrapper ==-->



        @yield('content')

        <!--== Start Footer Area Wrapper ==-->
        <footer class="footer-area mt-4">
            <div class="footer-main">
                <div class="container mt-6">
                    <div class="row">
                        <div class="col-sm-12 col-md-6 col-lg-4 col-xl-4">
                            <div class="widget-item">
                                <div class="about-widget">
                                    <a class="footer-logo" href="index.html">
                                        <img src="{{ asset('assets/img/bg remove logo.png') }}"
                                            alt="Food4All Logo">
                                    </a>
                                    <p>Food4All is dedicated to reducing food waste by connecting donors with those in
                                        need, ensuring surplus food reaches hungry communities efficiently and
                                        sustainably.</p>
                                    <div class="widget-total-raised">
                                        <h4 class="raised-title">Total Food Donated:</h4>
                                        <div class="raised-amount">1,250 Meals</div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-4 col-xl-4">
                            <div class="widget-item">
                                <h4 class="widget-title line-style">Gallery</h4>
                                <div class="widget-gallery">
                                    <div class="row row-cols-3 row-gutter-10">
                                        <div class="col">
                                            <div class="gallery-item">
                                                <img src="https://images.ctfassets.net/z0x29akdg5eb/45v6Acpl7DoCynbHlXpc0W/651d9fa67a6fbc69b1cf44eb9d77c2bd/palestine11_Homecard.png?w=541&h=304&fit=fill&q=80&fm=avif"
                                                    alt="Givest-HasTech" />

                                                <a class="icon" href="#/"><i class="icofont-instagram"></i></a>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="gallery-item">
                                                <img src="https://images.ctfassets.net/z0x29akdg5eb/6yXBXRluK0cwNnbFJ8Y0cK/73744d4dfa868acf4db367b674a9309b/EB2A3235.jpg?w=561&h=351&fit=fill&q=80&fm=avif"
                                                    alt="Givest-HasTech">
                                                <a class="icon" href="#/"><i
                                                        class="icofont-instagram"></i></a>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="gallery-item">
                                                <img src="https://images.ctfassets.net/z0x29akdg5eb/6APKqLU562KEpC36gAeHDC/400a5e289f169bbfe9a6871b5a6ef758/WF1993882_DSC08533__1_.jpg?w=561&h=351&fit=fill&q=80&fm=avif"
                                                    alt="Givest-HasTech">
                                                <a class="icon" href="#/"><i
                                                        class="icofont-instagram"></i></a>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="gallery-item">
                                                <img src="https://images.ctfassets.net/z0x29akdg5eb/46W9RBeSdCPivl7l7SBkgg/f42ece08bccc7c77559010b2ab7424ae/20240908_SDN_KassalaSchoolAlhafayerDistribution_AbubakarGARELNABEI-16__1___1_.jpg?w=561&h=351&fit=fill&q=80&fm=avif"
                                                    alt="Givest-HasTech">
                                                <a class="icon" href="#/"><i
                                                        class="icofont-instagram"></i></a>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="gallery-item">
                                                <img src="https://images.ctfassets.net/z0x29akdg5eb/6VnhBZx3jaRKjcBBdAZDGb/349b6786025b078c9e719191a4abdf8f/Cover_Photo_November_12.JPG?w=790&h=527&fit=fill&q=80&fm=avif"
                                                    alt="Givest-HasTech">
                                                <a class="icon" href="#/"><i
                                                        class="icofont-instagram"></i></a>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="gallery-item">
                                                <img src="https://images.ctfassets.net/z0x29akdg5eb/45LJjo0B0MVFvOklwgHiXs/9d626f3086c4328f122370c4192fcd9c/WF1966424_20241209_SYR_Emad-Etaki_0875.JPG?w=561&h=351&fit=fill&q=80&fm=avif"
                                                    alt="Givest-HasTech">
                                                <a class="icon" href="#/"><i
                                                        class="icofont-instagram"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-4 col-xl-4">
                            <div class="widget-item menu-wrap-two-column">
                                <h4 class="widget-title line-style">Quick Links</h4>
                                <nav class="widget-menu-wrap">
                                    <div class="row">
                                        <div class="col-6 col-sm-6 col-md-6 pr-sm-5">
                                            <ul class="nav-menu nav">
                                                <li><a href="{{ route('about.index') }}">About Us</a></li>
                                                <li><a href="{{ route('blog.index') }}">Blogs</a></li>
                                                <li><a href="{{ route('causes.index') }}">Causes Details</a></li>
                                                <li><a href="{{ route('contact.index') }}">Contact Us</a></li>
                                            </ul>
                                        </div>

                                    </div>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                <!--== Scroll Top Button ==-->
                <div class="scroll-to-top"><img src="assets/img/icons/arrow-up-line.png" alt="Icon-Image"></div>
            </div>
            <div class="footer-bottom">
                <div class="container">
                    <div class="footer-bottom-content">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <div class="widget-copyright text-center">
                                    <p>© 2025 <span>Food4All</span>. Made with <i class="icon_heart"></i> by <a
                                            target="_blank" href="https://www.hasthemes.com">HasThemes</a></p>
                                    <div class="social-icons">
                                        <a href="https://www.facebook.com/YourPage" target="_blank"
                                            style="margin-right: 15px; font-size: 24px;">
                                            <i class="icofont-facebook"></i>
                                        </a>
                                        <a href="https://twitter.com/YourProfile" target="_blank"
                                            style="margin-right: 15px; font-size: 24px;">
                                            <i class="icofont-twitter"></i>
                                        </a>
                                        <a href="https://www.instagram.com/YourProfile" target="_blank"
                                            style="font-size: 24px;">
                                            <i class="icofont-instagram"></i>
                                        </a>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="shape-layer">
                <img src="assets/img/shape/footer-line.png" alt="Image-Givest">
            </div>
        </footer>
        <!--== End Footer Area Wrapper ==-->

        <!--== Start Side Menu ==-->
        <aside class="off-canvas-wrapper">
            <div class="off-canvas-inner">
                <div class="off-canvas-overlay"></div>
                <!-- Start Off Canvas Content Wrapper -->
                <div class="off-canvas-content">
                    <!-- Off Canvas Header -->
                    <div class="off-canvas-header">
                        <div class="logo-area">
                            <a href="{{ route('dashboard') }}"><img src="assets/img/logo.png" alt="Logo" /></a>
                        </div>
                        <div class="close-action">
                            <button class="btn-close"><i class="icofont-close"></i></button>
                        </div>
                    </div>

                    <div class="off-canvas-item">
                        <!-- Start Mobile Menu Wrapper -->
                        <div class="res-mobile-menu menu-active-one">
                            <!-- Note Content Auto Generate By Jquery From Main Menu -->
                        </div>
                        <!-- End Mobile Menu Wrapper -->
                    </div>
                    <!-- Off Canvas Footer -->
                    <div class="off-canvas-footer"></div>
                </div>
                <!-- End Off Canvas Content Wrapper -->
            </div>
        </aside>
        <!--== End Side Menu ==-->
    </div>

    <!--=======================Javascript============================-->

    <!--=== Modernizr Min Js ===-->
    <script src="{{ asset('assets/js/modernizr.js') }}"></script>
    <!--=== jQuery Min Js ===-->
    <script src="{{ asset('assets/js/jquery-main.js') }}"></script>
    <!--=== jQuery Migration Min Js ===-->
    <script src="{{ asset('assets/js/jquery-migrate.js') }}"></script>
    <!--=== Popper Min Js ===-->
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <!--=== Bootstrap Min Js ===-->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <!--=== jquery Appear Js ===-->
    <script src="{{ asset('assets/js/jquery.appear.js') }}"></script>
    <!--=== jquery Swiper Min Js ===-->
    <script src="{{ asset('assets/js/swiper.min.js') }}"></script>
    <!--=== jquery Fancybox Min Js ===-->
    <script src="{{ asset('assets/js/fancybox.min.js') }}"></script>
    <!--=== jquery Aos Min Js ===-->
    <script src="{{ asset('assets/js/aos.min.js') }}"></script>
    <!--=== jquery Tilt Animation Js ===-->
    <script src="{{ asset('assets/js/tilt-animation.js') }}"></script>
    <!--=== jquery Scene Mouse Move Min Js ===-->
    <script src="{{ asset('assets/js/parallax.min.js') }}"></script>
    <!--=== jquery Slicknav Js ===-->
    <script src="{{ asset('assets/js/jquery.slicknav.js') }}"></script>
    <!--=== jquery Counterup Js ===-->
    <script src="{{ asset('assets/js/counterup.js') }}"></script>
    <!--=== jquery Waypoint Js ===-->
    <script src="{{ asset('assets/js/waypoint.js') }}"></script>
    <!--=== jquery Wow Min Js ===-->
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <!--=== jQuery EasyPieChart Min Js ===-->
    <script src="{{ asset('assets/js/jquery.easypiechart.min.js') }}"></script>

    <!--=== Custom Js ===-->
    <script src="{{ asset('assets/js/custom.js') }}"></script>

</body>

</html>
