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

    <style>
        :root {
            --luxury-teal: #004D40;
            --luxury-gold: #D4AF37;
            --gold-gradient: linear-gradient(45deg, #D4AF37, #B8860B);
        }

        .navbar-brand {
            font-weight: 800 !important;
            color: var(--luxury-gold) !important;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .bg-black { background: #111 !important; }

        .ftco-navbar-light .navbar-nav > .nav-item > .nav-link {
            color: var(--luxury-gold) !important;
            font-weight: 600 !important;
            opacity: 1 !important;
        }

        .ftco-navbar-light.scrolled .navbar-brand,
        .ftco-navbar-light.scrolled .navbar-nav > .nav-item > .nav-link {
            color: var(--luxury-teal) !important;
        }

        .btn-primary, .btn-add-cart {
            background: var(--luxury-teal) !important;
            border-color: var(--luxury-teal) !important;
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-primary:hover, .btn-add-cart:hover {
            background: var(--luxury-gold) !important;
            border-color: var(--luxury-gold) !important;
            transform: translateY(-1px);
        }

        /* Chatbot Styling */
        #chat-content::-webkit-scrollbar { width: 5px; }
        #chat-content::-webkit-scrollbar-thumb { background: var(--luxury-gold); border-radius: 10px; }
    </style>
</head>

<body class="goto-here">
    <div class="py-1 bg-black">
        <div class="container">
            <div class="row no-gutters d-flex align-items-start align-items-center px-md-0">
                <div class="col-lg-12 d-block">
                    <div class="row d-flex">
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center"><span class="icon-phone2"></span></div>
                            <span class="text">+1 (868) 222-3333</span>
                        </div>
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center"><span class="icon-paper-plane"></span></div>
                            <span class="text">support@eldereasett.com</span>
                        </div>
                        <div class="col-md-5 pr-4 d-flex topper align-items-center text-lg-right">
                            <span class="text">Premium Medical Supplies • Trinidad &amp; Tobago</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home.index') }}">
                 <span style="color: var(--luxury-gold);">ElderEaseTT</span>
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
                    <li class="nav-item d-flex align-items-center">
                        <div class="nav-link" style="color: var(--luxury-gold) !important; font-weight: 800; border: 1px solid var(--luxury-gold); border-radius: 20px; padding: 2px 15px !important; margin-right: 10px;">
                            <span class="icon-star"></span> {{ number_format(Auth::user()->fresh()->Current_Loyalty_Points) }} PTS
                        </div>
                    </li>

                    <li class="nav-item dropdown active">
                        <a class="nav-link dropdown-toggle" href="#" id="dropdown04" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">Account</a>
                        <div class="dropdown-menu" aria-labelledby="dropdown04">
                            <a class="dropdown-item" href="{{ route('cart.index') }}">Cart</a>
                            <a class="dropdown-item" href="#">Order History</a>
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
                    <li class="nav-item cta cta-colored">
                        <a href="{{ route('cart.index') }}" class="nav-link">
                            <span class="icon-shopping_cart"></span>
                            <x-core.cart-icon />
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <div id="chat-bubble" onclick="toggleChat()" style="position: fixed; bottom: 30px; right: 30px; width: 65px; height: 65px; background: var(--luxury-gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 4px 20px rgba(0,0,0,0.4); z-index: 9999; border: 2px solid #fff;">
        <span class="icon-chat" style="color: white; font-size: 24px;"></span>
    </div>

    <div id="chat-window" style="display: none; position: fixed; bottom: 110px; right: 30px; width: 350px; height: 480px; background: white; border-radius: 15px; flex-direction: column; box-shadow: 0 10px 30px rgba(0,0,0,0.2); z-index: 9999; overflow: hidden; border: 1px solid var(--luxury-teal);">
        <div style="background: var(--luxury-teal); color: white; padding: 15px; font-weight: bold; display: flex; justify-content: space-between; align-items: center;">
            <span>ElderEase AI Assistant</span>
            <span onclick="toggleChat()" style="cursor: pointer; font-size: 20px;">&times;</span>
        </div>
        <div id="chat-content" style="flex: 1; padding: 15px; overflow-y: auto; font-size: 14px; background: #f8f9fa; display: flex; flex-direction: column; gap: 10px;">
            <div style="background: white; padding: 10px 15px; border-radius: 15px 15px 15px 0; max-width: 85%; align-self: flex-start; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #eee;">
                Hello! I'm your ElderEase specialist. How can I help you find medical supplies today?
            </div>
        </div>
        <div style="padding: 15px; border-top: 1px solid #eee; display: flex; background: white;">
            <input type="text" id="chat-input" placeholder="Ask about mobility, beds..." style="flex: 1; border: 1px solid #ddd; border-radius: 25px; padding: 10px 15px; outline: none;">
            <button onclick="sendMessage()" style="background: var(--luxury-teal); color: white; border: none; border-radius: 50%; width: 40px; height: 40px; margin-left: 10px; cursor: pointer;">
                <span class="icon-paper-plane"></span>
            </button>
        </div>
    </div>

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
                        <p>Specializing in premium mobility and care equipment for Trinidad &amp; Tobago's caregivers.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <p>Copyright &copy; <script>document.write(new Date().getFullYear());</script> ElderEaseTT.</p>
        </div>
            </div>
        </div>
    </footer>

    <div id="ftco-loader" class="show fullscreen">
        <svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#004D40" />
        </svg>
    </div>

    <script src="{{ asset('template_default/js/jquery.min.js') }}"></script>
    <script src="{{ asset('template_default/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('template_default/js/main.js') }}"></script>

    <script>
        function toggleChat() {
            const win = document.getElementById('chat-window');
            win.style.display = (win.style.display === 'none' || win.style.display === '') ? 'flex' : 'none';
        }

        async function sendMessage() {
            const input = document.getElementById('chat-input');
            const content = document.getElementById('chat-content');
            const msg = input.value.trim();
            if (!msg) return;

            content.innerHTML += `<div style="background: var(--luxury-teal); color: white; padding: 10px 15px; border-radius: 15px 15px 0 15px; max-width: 85%; align-self: flex-end; margin-bottom: 5px;">${msg}</div>`;
            input.value = '';
            content.scrollTop = content.scrollHeight;

            try {
                const response = await fetch("{{ route('chatbot.ask') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ message: msg })
                });
                const data = await response.json();

                setTimeout(() => {
                    content.innerHTML += `<div style="background: var(--luxury-gold); color: white; padding: 10px 15px; border-radius: 15px 15px 15px 0; max-width: 85%; align-self: flex-start; margin-bottom: 5px;">${data.reply}</div>`;
                    content.scrollTop = content.scrollHeight;
                }, 500);
            } catch (e) { console.error(e); }
        }

        document.getElementById('chat-input').addEventListener('keypress', (e) => { if(e.key === 'Enter') sendMessage(); });
    </script>

</body>
</html>
