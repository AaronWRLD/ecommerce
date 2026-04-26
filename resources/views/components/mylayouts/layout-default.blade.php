<!DOCTYPE html>
<html lang="en">

<head>
    <title>ElderEaseTT - Premium Medical Supplies</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('template_default/css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/jquery.timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/style.css') }}">

    {{-- 🚨 LOAD YOUR LUXURY BRANDING 🚨 --}}
    <link rel="stylesheet" href="{{ asset('template_default/css/app.css') }}">
</head>

<body class="goto-here">
    {{-- Top Contact Bar --}}
    <div class="py-1 bg-black">
        <div class="container">
            <div class="row no-gutters d-flex align-items-start align-items-center px-md-0">
                <div class="col-lg-12 d-block">
                    <div class="row d-flex">
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center"><span class="icon-phone2"></span></div>
                            <span class="text" style="color: #fff;">+1 (868) 222-3333</span>
                        </div>
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center"><span class="icon-paper-plane"></span></div>
                            <span class="text" style="color: #fff;">support@eldereasett.com</span>
                        </div>
                        <div class="col-md-5 pr-4 d-flex topper align-items-center text-lg-right">
                            <span class="text" style="color: var(--luxury-gold); font-weight: 700;">PREMIUM MEDICAL SUPPLIES • TRINIDAD & TOBAGO</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            {{-- ElderEase Gold Logo --}}
            <a class="navbar-brand" href="{{ route('home.index') }}">
            <span style="color: var(--luxury-gold) !important;">ElderEaseTT</span>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
                aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menu
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a href="{{ route('home.index') }}" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="{{ route('shop.index') }}" class="nav-link">Shop</a></li>

                    @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropdown04" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Account</a>
                        <div class="dropdown-menu" aria-labelledby="dropdown04">
                            <a class="dropdown-item" href="{{ route('cart.index') }}">My Profile</a>
                            <a class="dropdown-item" href="#">My Points</a>
                            <a class="dropdown-item" href="#">My Orders</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </div>
                    </li>
                    @endauth

                    <li class="nav-item"><a href="#" class="nav-link">Contact</a></li>

                    @guest
                    <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Login</a></li>
                    <li class="nav-item"><a href="{{ route('register') }}" class="nav-link">Register</a></li>
                    @endguest

                    @auth
                    {{-- 🚨 FIXED CART COUNTER - USES SESSION DATA 🚨 --}}
                    <li class="nav-item cta cta-colored">
                        <a href="{{ route('cart.index') }}" class="nav-link">
                            <span class="icon-shopping_cart" style="color: #000 !important;"></span>
                            <span class="ml-1" style="color: #000 !important; font-weight: 800;">
                                [{{ is_array(session('cart')) ? count(session('cart')) : 0 }}]
                            </span>
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    {{-- Full Footer --}}
    <footer class="ftco-footer ftco-section">
        <div class="container">
            <div class="row">
                <div class="mouse">
                    <a href="#" class="mouse-icon">
                        <div class="mouse-wheel"><span class="ion-ios-arrow-up"></span></div>
                    </a>
                </div>
            </div>
            <div class="row mb-5">
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">ElderEaseTT</h2>
                        <p>Providing professional-grade medical supplies with a commitment to caregiver support and loyalty rewards.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Quick Links</h2>
                        <ul class="list-unstyled">
                            <li><a href="{{ route('shop.index') }}" class="py-2 d-block">Browse Shop</a></li>
                            <li><a href="#" class="py-2 d-block">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <p>Copyright &copy; <script>document.write(new Date().getFullYear());</script> ElderEaseTT. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    {{-- Loading Spinner --}}
    <div id="ftco-loader" class="show fullscreen">
        <svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#004D40" />
        </svg>
    </div>

    {{-- All Core Scripts --}}
    <script src="{{ asset('template_default/js/jquery.min.js') }}"></script>
    <script src="{{ asset('template_default/js/jquery-migrate-3.0.1.min.js') }}"></script>
    <script src="{{ asset('template_default/js/popper.min.js') }}"></script>
    <script src="{{ asset('template_default/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('template_default/js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('template_default/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('template_default/js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('template_default/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('template_default/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('template_default/js/aos.js') }}"></script>
    <script src="{{ asset('template_default/js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('template_default/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('template_default/js/scrollax.min.js') }}"></script>
    <script src="{{ asset('template_default/js/main.js') }}"></script>

</body>
</html>
