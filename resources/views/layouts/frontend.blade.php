<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <title>Tuku Motor</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta property="og:title" content="">
    <meta property="og:type" content="">
    <meta property="og:url" content="">
    <meta property="og:image" content="">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend') }}/imgs/logo/logo.png">
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/main.css">
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/custom.css">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Batas garis tampilan Mobile -->
    <style>
        @media (max-width: 768px) {
            .header-area {
                border-bottom: 1px solid #e5e5e5;
                padding-bottom: 58px;
            }
        }
    </style>
</head>

<body>
    <!-- Global background canvas covering entire viewport -->
    <canvas id="hero-wave-canvas" class="hero-wave-canvas" aria-hidden="true"></canvas>
    <header class="header-area header-style-1 header-height-2" style="position: relative;">
        <div class="header-middle header-middle-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="header-wrap">
                    <div class="logo logo-width-1">
                        <div class="banner-logo">
                            <a href="{{ route('homepage') }}" class="d-flex align-items-center">
                                <img src="{{ asset('frontend') }}/imgs/logo/logo.png" width="200" height="60"
                                    alt="logo">
                            </a>
                        </div>
                    </div>

                    <div class="header-right">
                        <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block">
                            <nav>
                                <ul>
                                    <li><a href="{{route('home')}}">Beranda </a></li>
                                    <li><a href="{{route('about')}}">Tentang</a></li>
                                    <li><a href="{{route('contact')}}">Kontak</a></li>
                                    <li><a href="{{route('spk')}}">Rekomendasi Motor Bekas</a></li>
                                </ul>
                            </nav>
                        </div>
                        <!-- Tombol Auth (Login & Daftar) - show only for guests on desktop -->
                        <div class="main-categori-wrap d-none d-lg-flex auth-buttons">
                            @guest
                                <a class="categori-button login-btn" href="{{ route('login') }}">
                                    <span class="fi-rs-key text-white me-2"></span>
                                    <span class="text-white">Login</span>
                                </a>
                                <a class="categori-button register-btn" href="{{ route('register') }}">
                                    <span class="fi-rs-user-add me-2"></span>
                                    <span>Daftar</span>
                                </a>
                            @else
                                <div class="d-flex align-items-center">
                                    <span class="me-3 text-white">{{ Auth::user()->name }}</span>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                        style="display:inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                                    </form>
                                </div>
                            @endguest
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- Mobile auth buttons (visible only on small screens) -->
        <div class="d-lg-none" style="position: absolute; right: 12px; top: 10px; z-index:60;">
            @guest
                <a href="{{ route('login') }}" class="btn btn-sm"
                    style="background:transparent; border:1px solid #ffffffff; color: #ffffffff; padding:6px 8px; border-radius:6px; margin-right:6px; font-size:13px;">Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm"
                    style="background:#ff7f00; color:#fff; padding:6px 10px; border-radius:6px; font-size:13px;">Sign Up</a>
            @else
                <a href="#" class="btn btn-sm"
                    style="background:transparent; border:1px solid #eee; color:#333; padding:6px 8px; border-radius:6px; font-size:13px;">{{ Auth::user()->name }}</a>
            @endguest
        </div>
    </header>

    @yield('content')

    <footer class="pb-6 pt-16 lg:pb-8 lg:pt-24 main">
        <div class="px-4 lg:px-8">
            <div class="container">
                <div class="border-top mt-0 pt-1">
                    <div class="row">
                        <!-- Middle: Install App -->
                        <div class="col-lg-6 col-md-6 contact-col">
                            <div class="banner-logo">
                                <a href="{{ route('homepage') }}" class="d-flex align-items-center">
                                    <img src="{{ asset('frontend') }}/imgs/logo/logo.png" width="auto" height="auto"
                                        alt="logo">
                                </a>
                            </div>

                            <h5 class="mt-20 mb-10 fw-600 text-grey-8 fs-4">Contact</h5>
                            <div class="contact-lines">
                                <p><strong>Alamat:</strong> Jl. Soekarno Hatta No.62, Kota Kediri</p>
                                <p><strong>Phone:</strong> 0856-8796-0972</p>
                                <p><strong>Email:</strong> contact@tukumotor.com</p>
                            </div>
                        </div>

                        <!-- Right:  navigation -->
                        <div class="col-lg-6 col-md-6 footer-right text-end">
                            <div class="auth-buttons mb-3">
                                <a class="btn btn-warning me-2" href="{{ route('login') }}">Login</a>
                                <a class="btn btn-warning" href="{{ route('register') }}">Daftar</a>
                            </div>

                            <ul class="main-menu footer-nav list-unstyled">
                                <li><a href="{{route('home')}}">Beranda</a></li>
                                <li><a href="{{route('about')}}">Tentang</a></li>
                                <li><a href="{{route('contact')}}">Kontak</a></li>
                            </ul>
                            <ul class="footer-rekomend list-unstyled">
                                <li><a href="{{route('spk')}}">Rekomendasi Motor Bekas</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="container pb-4 mt-0">
                    <div class="row align-items-center">
                        <div class="col-12 mb-3">
                            <div class="footer-bottom"></div>
                        </div>

                        <div class="col-lg-4 col-md-4">
                            <small class="text-muted">
                                <a href="/privacy-policy" class="text-muted">Privacy Policy</a> |
                                <a href="/terms-conditions" class="text-muted"> Terms &amp; Conditions</a>
                            </small>
                        </div>

                        <div class="col-lg-4 col-md-4 text-center">
                            <!-- keep empty or future center links -->
                        </div>

                        <div class="col-lg-4 col-md-4 text-lg-end text-start">
                            <small class="text-muted d-block">&copy; Tuku Motor All rights reserved</small>
                            <small class="text-muted d-block">Designed by Fakultas Teknik UNISKA - Kediri</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Vendor JS-->
    <script src="{{ asset('frontend/js/vendor/modernizr-3.6.0.min.js') }}"></script>
    <script src="{{ asset('frontend/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('frontend/js/vendor/jquery-migrate-3.3.0.min.js') }}"></script>
    <script src="{{ asset('frontend/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/slick.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/jquery.syotimer.min.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/wow.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/jquery-ui.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/magnific-popup.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/select2.min.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/waypoints.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/counterup.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/images-loaded.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/isotope.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/scrollup.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/jquery.vticker-min.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/jquery.theia.sticky.js') }}"></script>
    <script src="{{ asset('frontend/js/plugins/jquery.elevatezoom.js') }}"></script>
    <!-- Template  JS -->
    <script src="{{ asset('frontend/js/hero-wave.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js?v=3.3') }}"></script>
    <script src="{{ asset('frontend/js/shop.js?v=3.3') }}"></script>
    @stack('scripts')
</body>

</html>