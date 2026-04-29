<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield('title', 'ElderEaseTT - Premium Medical Supplies')</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">

    {{-- Template CSS --}}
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

    {{-- ElderEaseTT Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('template_default/css/main.css') }}">

    @stack('styles')
</head>

<body class="goto-here">

    {{-- Top Contact Bar --}}
    <div class="ee-topbar">
        <div class="container">
            <div class="ee-topbar-content">

                <div class="ee-topbar-item">
                    <span class="icon-phone2"></span>
                    <span>+1 (868) 222-3333</span>
                </div>

                <div class="ee-topbar-item">
                    <span class="icon-paper-plane"></span>
                    <span>support@eldereasett.com</span>
                </div>

                <div class="ee-topbar-item ee-topbar-slogan">
                    PREMIUM MEDICAL SUPPLIES • TRINIDAD & TOBAGO
                </div>

            </div>
        </div>
    </div>

    {{-- Main Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light ftco_navbar ftco-navbar-light ee-navbar" id="ftco-navbar">
        <div class="container">

            <a class="navbar-brand ee-logo" href="{{ route('home.index') }}">
                ElderEaseTT
            </a>

            <button class="navbar-toggler ee-menu-button" type="button" data-toggle="collapse" data-target="#ftco-nav"
                aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menu
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto align-items-lg-center">

                    <li class="nav-item">
                        <a href="{{ route('home.index') }}" class="nav-link">Home</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('shop.index') }}" class="nav-link">Shop</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('blog.index') }}" class="nav-link">Blog</a>
                    </li>

                    @guest
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link">Login</a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="nav-link ee-register-link">Register</a>
                        </li>
                    @endguest

                    @auth
                        <li class="nav-item dropdown ee-account-dropdown">
                            <a class="nav-link dropdown-toggle ee-account-toggle" href="#" id="accountDropdown"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Account
                            </a>

                            <div class="dropdown-menu ee-dropdown" aria-labelledby="accountDropdown">

                                <div class="ee-dropdown-header">
                                    <div class="ee-user-avatar">
                                        {{ strtoupper(substr(auth()->user()->Firstname ?? 'U', 0, 1)) }}
                                    </div>

                                    <div class="ee-user-details">
                                        <p class="ee-user-name">
                                            {{ auth()->user()->Firstname ?? 'User' }}
                                        </p>

                                        <small class="ee-user-email">
                                            {{ auth()->user()->Email_Address ?? '' }}
                                        </small>
                                    </div>
                                </div>

                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                <span class="ee-dropdown-icon">👤</span>
                                <span>My Profile</span>
                                </a>

                                <a class="dropdown-item" href="{{ route('points.index') }}">
                                <span class="ee-dropdown-icon">⭐</span>
                                <span>My Points</span>
                                </a>


                                 <a class="dropdown-item" href="{{ route('orders.index') }}">
                                 <span class="ee-dropdown-icon">📦</span>
                                 <span>My Orders</span>
                                </a>

                                <div class="dropdown-divider"></div>

                                <a class="dropdown-item ee-logout-link" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <span class="ee-dropdown-icon">↪</span>
                                    <span>Logout</span>
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>

                            </div>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('cart.index') }}" class="ee-cart-pill">
                                <span class="icon-shopping_cart"></span>
                                <span>Cart</span>
                                <strong>{{ collect(session('cart', []))->sum('quantity') }}</strong>
                            </a>
                        </li>
                    @endauth

                </ul>
            </div>

        </div>
    </nav>

    {{-- Flash Messages --}}
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
    </div>

    {{-- Page Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="ftco-footer ftco-section">
        <div class="container">

            <div class="row mb-5">

                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">ElderEaseTT</h2>
                        <p>
                            Providing professional-grade medical supplies with a commitment to caregiver support
                            and loyalty rewards.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Quick Links</h2>
                        <ul class="list-unstyled">
                            <li>
                                <a href="{{ route('shop.index') }}" class="py-2 d-block">Browse Shop</a>
                            </li>
                            <li>
                                <a href="#" class="py-2 d-block">Privacy Policy</a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-md-12 text-center">
                    <p>
                        Copyright &copy;
                        <script>document.write(new Date().getFullYear());</script>
                        ElderEaseTT. All rights reserved.
                    </p>
                </div>
            </div>

        </div>
    </footer>

    {{-- ElderEaseTT AI Chatbot --}}
<div class="ee-chatbot-widget" id="eeChatbotWidget">
    <button class="ee-chatbot-toggle" id="eeChatbotToggle" type="button">
        💬
    </button>

    <div class="ee-chatbot-box" id="eeChatbotBox">
        <div class="ee-chatbot-header">
            <div>
                <h4>ElderEaseTT Assistant</h4>
                <p>AI product support</p>
            </div>

            <button type="button" id="eeChatbotClose">×</button>
        </div>

        <div class="ee-chatbot-messages" id="eeChatbotMessages">
            <div class="ee-chat-message bot">
                Hello! Tell me what care product you need help finding.
            </div>
        </div>

        <form class="ee-chatbot-form" id="eeChatbotForm">
            <input type="text"
                   id="eeChatbotInput"
                   placeholder="Ask about wheelchairs, beds, wound care..."
                   autocomplete="off">

            <button type="submit">Send</button>
        </form>
    </div>
</div>

    {{-- Loading Spinner --}}
    <div id="ftco-loader" class="show fullscreen">
        <svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4"
                stroke-miterlimit="10" stroke="#004D40" />
        </svg>
    </div>

    {{-- Template Scripts --}}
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

    <script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('eeChatbotToggle');
    const closeBtn = document.getElementById('eeChatbotClose');
    const box = document.getElementById('eeChatbotBox');
    const form = document.getElementById('eeChatbotForm');
    const input = document.getElementById('eeChatbotInput');
    const messages = document.getElementById('eeChatbotMessages');

    function openChatbot() {
        box.classList.add('active');
    }

    function closeChatbot() {
        box.classList.remove('active');
    }

    function addMessage(text, sender = 'bot') {
        const message = document.createElement('div');
        message.className = 'ee-chat-message ' + sender;
        message.textContent = text;

        messages.appendChild(message);
        messages.scrollTop = messages.scrollHeight;
    }

    function addProducts(products) {
        if (!products || products.length === 0) {
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.className = 'ee-chat-products';

        products.forEach(function (product) {
            const card = document.createElement('a');
            card.className = 'ee-chat-product-card';
            card.href = product.url;

            card.innerHTML = `
                <img src="${product.image}" alt="${product.name}">
                <div>
                    <strong>${product.name}</strong>
                    <span>${product.category}</span>
                    <p>TT$${product.price}</p>
                </div>
            `;

            wrapper.appendChild(card);
        });

        messages.appendChild(wrapper);
        messages.scrollTop = messages.scrollHeight;
    }

    toggle.addEventListener('click', openChatbot);
    closeBtn.addEventListener('click', closeChatbot);

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const userMessage = input.value.trim();

        if (!userMessage) {
            return;
        }

        addMessage(userMessage, 'user');
        input.value = '';

        addMessage('Thinking...', 'bot loading');

        fetch("{{ route('chatbot.ask') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                message: userMessage
            })
        })
        .then(response => response.json())
        .then(data => {
            const loadingMessage = messages.querySelector('.ee-chat-message.loading');

            if (loadingMessage) {
                loadingMessage.remove();
            }

            addMessage(data.reply, 'bot');
            addProducts(data.products);
        })
        .catch(() => {
            const loadingMessage = messages.querySelector('.ee-chat-message.loading');

            if (loadingMessage) {
                loadingMessage.remove();
            }

            addMessage('Sorry, I had trouble answering. Please try again.', 'bot');
        });
    });
});
</script>

    @stack('scripts')

</body>
</html>
