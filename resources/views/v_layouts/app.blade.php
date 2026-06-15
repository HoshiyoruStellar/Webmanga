<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>@yield('title', 'ShokuX')</title>

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('frontend/templatemo_589_lugx_gaming/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ asset('frontend/templatemo_589_lugx_gaming/assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/templatemo_589_lugx_gaming/assets/css/templatemo-lugx-gaming.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/templatemo_589_lugx_gaming/assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/templatemo_589_lugx_gaming/assets/css/animate.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f1f1f1;
            color: #222;
        }

        a {
            text-decoration: none;
        }

        .btn {
            border-radius: 14px;
        }

        .btn:hover {
            filter: brightness(0.95);
        }

        .text-muted {
            color: #6b6b6b !important;
        }

        .header-area {
            display: none;
        }

        footer {
            padding: 1.5rem 0;
            text-align: center;
            font-size: 0.95rem;
            color: #7a7a7a;
            background: transparent;
        }

        .fa-home,
        .fa-utensils,
        .fa-tags,
        .fa-history,
        .fa-map-marker-alt,
        .fa-headset,
        .fa-cog,
        .fa-user,
        .fa-shopping-cart,
        .fa-search {
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="container mt-3 mb-4">
        @auth
            <div class="d-flex flex-wrap justify-content-between align-items-center rounded-3xl border border-gray-300 bg-white/10 p-3 shadow-sm">
                <div class="text-dark">
                    <strong>{{ auth()->user()->nama }}</strong>, selamat datang kembali!
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('promo') }}" class="btn btn-sm btn-outline-danger">Promo</a>
                    <a href="{{ route('order.history') }}" class="btn btn-sm btn-outline-success">Riwayat Order</a>
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary">My Profile</a>
                    <form id="frontend-logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Logout</button>
                    </form>
                </div>
            </div>
        @endauth
        @guest
            <div class="d-flex justify-content-end gap-2 mb-3">
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-outline-danger">Daftar</a>
            </div>
        @endguest
    </div>

    @yield('content')

    <footer>
        <div class="container">
            <p>© 2026 ShokuX. All rights reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <!-- Bootstrap core JavaScript -->
    <script src="{{ asset('frontend/templatemo_589_lugx_gaming/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/templatemo_589_lugx_gaming/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/templatemo_589_lugx_gaming/assets/js/isotope.min.js') }}"></script>
    <script src="{{ asset('frontend/templatemo_589_lugx_gaming/assets/js/owl-carousel.js') }}"></script>
    <script src="{{ asset('frontend/templatemo_589_lugx_gaming/assets/js/counter.js') }}"></script>
    <script src="{{ asset('frontend/templatemo_589_lugx_gaming/assets/js/custom.js') }}"></script>
    @stack('scripts')
</body>
</html>
