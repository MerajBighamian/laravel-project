<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'آموزشگاه شیرینی‌پزی' }}</title>

    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/custom.css')}}">


    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('/img/Vector.png') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('/css/bootstrap-icons.css') }}">

    <style>
        @font-face {
            font-family: 'IRANYekanXVF';
            src: url('/fonts/IRANYekanXVF.woff2') format('woff2-variations'),
                 url('/fonts/IRANYekanXVF.woff') format('woff-variations'),
                 url('/fonts/IRANYekanXVF.woff') format('woff');
            font-weight: 100 1000;
            font-display: fallback;
            font-variation-settings: "dots" 1;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'IRANYekanXVF', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #fff;
            color: #737373;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Selection Color */
        ::selection {
            background: #DB7F46;
            color: white;
        }

        /* Remove default link styles */
        a {
            text-decoration: none;
        }

        /* Utility Classes */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Loading Spinner */
        .spinner-border {
            width: 20px;
            height: 20px;
            border: 2px solid currentColor;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spinner-border 0.75s linear infinite;
        }

        @keyframes spinner-border {
            to { transform: rotate(360deg); }
        }

        /* Responsive Images */
        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        /* Focus Styles */
        *:focus {
            outline: 2px solid #DB7F46;
            outline-offset: 2px;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #DB7F46;
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #c96f3d;
        }
    </style>

    @livewireStyles
</head>
<body>
        <!-- Landing Header -->
    <header
        style="position: fixed; top: 0; left: 0; right: 0; background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(10px); box-shadow: 0 2px 20px rgba(0,0,0,0.08); z-index: 1000; transition: all 0.3s;">
        <div
            style="max-width: 1200px; margin: 0 auto; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center;">
            <!-- Logo -->
            <a href="/"
                style="display: flex; align-items: center; gap: 12px; text-decoration: none; transition: all 0.3s;"
                onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                <img src="{{ asset('img/landing/Logo.svg') }}" alt="لیکا پیستری" style="height: 45px; width: auto;">
            </a>

            <!-- Navigation -->
            <nav id="desktopNav" style="display: flex; align-items: center; gap: 40px;">
                <a href="{{ route('frontend.home') }}#courses"
                    style="color: #737373; text-decoration: none; font-weight: 500; font-size: 16px; transition: all 0.2s; position: relative;"
                    onmouseover="this.style.color='#DB7F46'" onmouseout="this.style.color='#737373'">
                    دوره‌های آموزشی
                </a>
                <a href="{{ route('frontend.home') }}#instructor"
                    style="color: #737373; text-decoration: none; font-weight: 500; font-size: 16px; transition: all 0.2s;"
                    onmouseover="this.style.color='#DB7F46'" onmouseout="this.style.color='#737373'">
                    مدرس
                </a>
                <a href="{{ route('frontend.home') }}#testimonials"
                    style="color: #737373; text-decoration: none; font-weight: 500; font-size: 16px; transition: all 0.2s;"
                    onmouseover="this.style.color='#DB7F46'" onmouseout="this.style.color='#737373'">
                    نظرات
                </a>
                <a href="{{ route('user.login') }}"
                    style="background: #DB7F46; color: white; padding: 12px 30px; border-radius: 50px; font-weight: 600; font-size: 15px; text-decoration: none; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(219, 127, 70, 0.3);"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(219, 127, 70, 0.4)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(219, 127, 70, 0.3)'">
                    <i class="bi bi-box-arrow-in-left"></i>
                    <span>ورود</span>
                </a>
            </nav>

            <!-- Mobile Menu Toggle -->
            <button id="mobileMenuToggle"
                style="display: none; background: none; border: none; font-size: 28px; color: #292929; cursor: pointer;">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu"
            style="display: none; background: white; border-top: 1px solid #f0f0f0; padding: 20px 40px;">
            <nav style="display: flex; flex-direction: column; gap: 20px;">
                <a href="{{ route('frontend.home') }}#courses"
                    style="color: #737373; text-decoration: none; font-weight: 500; font-size: 16px; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                    دوره‌های آموزشی
                </a>
                <a href="{{ route('frontend.home') }}#instructor"
                    style="color: #737373; text-decoration: none; font-weight: 500; font-size: 16px; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                    مدرس
                </a>
                <a href="{{ route('frontend.home') }}#testimonials"
                    style="color: #737373; text-decoration: none; font-weight: 500; font-size: 16px; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                    نظرات
                </a>
                <a href="{{ route('user.login') }}"
                    style="background: #DB7F46; color: white; padding: 12px 30px; border-radius: 50px; font-weight: 600; font-size: 15px; text-decoration: none; text-align: center; margin-top: 10px;">
                    ورود به سیستم
                </a>
            </nav>
        </div>
    </header>


    {{ $slot }}
    <!-- Footer -->
    <!-- Main Footer Section -->
    <footer class="main-footer d-none d-lg-block">
        <div class="container-fluid">
            <div class="footer-content-box">
                <!-- Logo, Title and Menu -->
                <div class="footer-main-content">
                    <!-- Logo -->
                    <div class="footer-logo">
                        <img src="{{asset('img/landing/Logo.svg')}}" alt="لیکاپیستری">
                    </div>
                    
                    <!-- Title -->
                    <h3 class="footer-title">
                        لیکا پیستری منبع آموزش‌های متنوع و به روز شیرینی پزی ملل مختلف
                    </h3>
                    
                    <!-- Navigation Menu -->
                    <nav class="footer-nav-menu">
                        <ul id="footerMenu">
                            <!-- منو مطابق با main-descktop-header -->
                            <li><a href="{{ route('frontend.home') }}">صفحه اصلی</a></li>
                            <li><a href="{{ route('frontend.home') }}#courses">دوره‌های آموزشی</a></li>
                            <li><a href="#">درباره ما</a></li>
                            <li><a href="#">تماس با ما</a></li>
                        </ul>
                    </nav>
                </div>
                
                <!-- Bottom Bar -->
                <div class="footer-bottom-bar">
                    <!-- Left - Badges -->
                    <div class="footer-badges">
                        <img src="{{asset('img/landing/licence/enamad.png')}}" alt="نشان ۱">
                        <img src="{{asset('img/landing/licence/zarinpall.png')}}" alt="نشان ۲">
                        <img src="{{asset('img/landing/licence/mojavez.png')}}" alt="نشان ۳">
                    </div>
                    
                    <!-- Center - Copyright -->
                    <div class="footer-copyright">
                        <p class="copyright-text">
                            پروژه آموزش آنلاین
                        </p>
                        <p class="designer-credit">
                            معراج بیغمیان
                        </p>
                    </div>
                    
                    <!-- Right - Social Media -->
                    <div class="footer-social">
                        <a href="https://www.instagram.com/likapastry?igsh=ZGUzMzM3NWJiOQ==" target="_blank" class="social-icon">
                            <img src="{{asset('img/landing/Social/instagram.svg')}}" alt="اینستاگرام">
                        </a>
                        <a href="https://t.me/@Kamyar_amir" target="_blank" class="social-icon">
                            <img src="{{asset('img/landing/Social/telegram.svg')}}" alt="تلگرام">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Footer (Simplified Version) -->
    <footer class="mobile-footer d-block d-lg-none" style="background-color: #FAF6F3; padding: 20px; text-align: center;">
        <div class="container">
            <div class="row">
                <div class="col-12 mb-3">
                    <img src="{{asset('img/landing/Logo.svg')}}" alt="لیکاپیستری" style="max-width: 150px;">
                </div>
                <div class="col-12 mb-3">

                </div>
                <div class="col-12 mb-3">
                    <div style="display: flex; justify-content: center; gap: 20px;">
                        <a href="https://www.instagram.com/likapastry?igsh=ZGUzMzM3NWJiOQ==" target="_blank">
                            <i class="fab fa-instagram" style="font-size: 24px; color: #292929;"></i>
                        </a>
                        <a href="https://t.me/@Kamyar_amir" target="_blank">
                            <i class="fab fa-telegram" style="font-size: 24px; color: #292929;"></i>
                        </a>
                    </div>
                </div>
                <div class="col-12">
                    <p style="color: #737373; font-size: 12px;">
                        تمامی حقوق مادی و معنوی این وبسایت متعلق به لیکا پیستری می‌باشد.
                    </p>
                    <p style="color: #737373; font-size: 12px;">
                        معراج بیغمیان
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{asset('js/front-end.js')}}"></script>
    @livewireScripts
</body>
</html>
