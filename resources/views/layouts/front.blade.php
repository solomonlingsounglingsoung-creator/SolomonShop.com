
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Bike Shop')</title>

    <link rel="icon" href="{{ asset('front-assets/assets/favicon.ico') }}">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Theme CSS -->
    <link href="{{ asset('front-assets/css/styles.css') }}" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            color: #120202;
            background: linear-gradient(135deg, #5e6060, #bfbaba, #141414);
        }

        /* NAVBAR */

        .navbar.navbar-expand-lg {
            background: #030f29 !important;
            padding: 15px 0;
            width: 100%;
        }

        .navbar .navbar-brand {
            color: white !important;
            font-size: 32px;
            font-weight: 900;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        .navbar .nav-link {
            color: white !important;
            font-size: 15px;
            transition: 0.3s;
        }

        .navbar .nav-link:hover {
            color: #58a6ff !important;
        }

        .navbar .navbar-toggler {
            border: 1px solid white;
            padding: 8px 12px;
        }

        .navbar .navbar-toggler-icon {
            filter: invert(1);
        }

        /* CART */

        .navbar .btn-outline-dark {
            color: white !important;
            border-color: white !important;
            transition: 0.3s;
        }

        .navbar .btn-outline-dark:hover {
            background: #087cff !important;
            border-color: #087cff !important;
        }

        #item-count {
            background: #087cff !important;
            color: white !important;
        }

        /* DROPDOWN */

        .navbar .dropdown-menu {
            border: none;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            padding: 8px;
            min-width: 210px;
        }

        .navbar .dropdown-item {
            padding: 10px 15px;
            border-radius: 5px;
            color: #212529;
        }

        .navbar .dropdown-item:hover {
            background: #e9f1f1;
            color: #087cff;
        }

        /* USER PROFILE DROPDOWN */

        .user-dropdown-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: white !important;
            background: transparent !important;
            border: none !important;
            padding: 5px 10px;
            font-size: 15px;
            font-weight: 500;
            box-shadow: none !important;
        }

        .user-dropdown-btn:hover,
        .user-dropdown-btn:focus {
            color: #58a6ff !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        .user-navbar-image {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center;
            border: 2px solid white;
            display: inline-block;
        }

        .user-navbar-icon {
            font-size: 38px;
            color: white;
            line-height: 1;
        }

        /* MAIN */

        main {
            min-height: 60vh;
            width: 100%;
        }

        /* FOOTER */

        .footer {
            margin-top: 50px;
            background: #030f29;
            color: white;
            padding: 40px 30px 15px;
        }

        .footer-box {
            display: flex;
            justify-content: space-around;
            gap: 30px;
            max-width: 1100px;
            margin: auto;
        }

        .footer-item {
            flex: 1;
            min-width: 0;
        }

        .footer-item h3 {
            color: #58a6ff;
            margin-bottom: 15px;
            font-size: 21px;
        }

        .footer-item p {
            color: #ddd;
            margin: 10px 0;
            font-size: 14px;
            line-height: 1.7;
        }

        .footer-item p i {
            color: #58a6ff;
            margin-right: 5px;
        }

        /* ADDRESS */

        .footer-address {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 12px;
        }

        .footer-address i {
            color: #58a6ff;
            font-size: 18px;
            margin-top: 2px;
        }

        .footer-address span {
            color: #ddd;
            font-size: 14px;
            line-height: 1.7;
        }

        .copyright {
            text-align: center;
            border-top: 1px solid #333;
            margin-top: 30px;
            padding-top: 15px;
            color: #aaa;
            font-size: 13px;
        }

        /* TABLET */

        @media (max-width: 991px) {

            .navbar .navbar-collapse {
                padding: 20px 0 10px;
            }

            .navbar .navbar-nav {
                width: 100%;
                margin: 0 0 15px !important;
                gap: 5px;
            }

            .navbar .nav-item {
                width: 100%;
            }

            .navbar .nav-link {
                padding: 12px 15px;
                border-radius: 6px;
            }

            .navbar .nav-link:hover {
                background: rgba(255,255,255,0.08);
            }

            .navbar .btn-outline-dark {
                display: inline-flex;
                align-items: center;
                width: fit-content;
                margin: 0 0 15px 0 !important;
                padding: 10px 15px;
            }

            .navbar .dropdown.mx-3 {
                margin: 0 !important;
                width: fit-content;
            }

            .navbar .dropdown-menu {
                position: static !important;
                width: 100%;
                margin-top: 8px;
            }

            .user-dropdown-btn {
                margin-bottom: 5px;
            }

            .footer-box {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 30px;
            }

            .footer-item {
                width: 100%;
            }

            .footer-address {
                justify-content: center;
            }
        }

        /* MOBILE */

        @media (max-width: 576px) {

            .navbar.navbar-expand-lg {
                padding: 12px 0;
            }

            .navbar .container {
                padding-left: 18px;
                padding-right: 18px;
            }

            .navbar .navbar-brand {
                font-size: 25px;
            }

            .navbar .navbar-toggler {
                padding: 7px 10px;
            }

            .navbar .navbar-collapse {
                padding-top: 22px;
            }

            .navbar .navbar-nav {
                margin-bottom: 18px !important;
            }

            .navbar .nav-link {
                font-size: 15px;
                padding: 13px 15px;
            }

            .navbar .btn-outline-dark {
                margin-bottom: 15px !important;
            }

            .navbar .dropdown.mx-3 {
                margin-bottom: 5px !important;
            }

            .user-dropdown-btn {
                margin-bottom: 5px;
                max-width: 100%;
            }

            .footer {
                padding: 35px 20px 15px;
            }

            .footer-item {
                width: 100%;
            }

            .copyright {
                font-size: 12px;
            }
        }

        /* SMALL MOBILE */

        @media (max-width: 360px) {

            .navbar .navbar-brand {
                font-size: 22px;
            }

            .navbar .container {
                padding-left: 14px;
                padding-right: 14px;
            }
        }
    </style>

    @yield('styles')

</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container px-4 px-lg-5">

            <a class="navbar-brand" href="{{ route('shop') }}">
                BIKE SHOP
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">

                <!-- NAVIGATION -->

                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('shop') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('shop') }}#about">
                            About
                        </a>
                    </li>

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle"
                           id="navbarDropdown"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            Shop
                        </a>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item" href="{{ route('shop') }}">
                                    All Products
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ route('shop') }}#popular">
                                    Popular Items
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ route('shop') }}#new-arrivals">
                                    New Arrivals
                                </a>
                            </li>

                        </ul>

                    </li>

                </ul>

                <!-- CART -->

                <a href="{{ route('item-carts.carts') }}"
                   class="btn btn-outline-dark me-3">

                    <i class="bi-cart-fill me-1"></i>
                    Cart

                    <span class="badge bg-dark text-white ms-1 rounded-pill"
                          id="item-count">0</span>

                </a>

                <!-- AUTHENTICATION -->

                @guest

                    <a href="{{ route('login') }}"
                       class="btn text-white mx-2">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-dark">
                        Register
                    </a>

                @else

                    @php
                        $user = Auth::user();

                        $isAdmin = in_array($user->role, [
                            'Admin',
                            'Super Admin'
                        ]);

                        // Profile image: support both profile and profile_image
                        $profilePath = $user->profile ?: $user->profile_image;

                        $profilePath = $profilePath
                            ? ltrim($profilePath, '/')
                            : null;

                        $profileExists = $profilePath &&
                            file_exists(public_path($profilePath));
                    @endphp

                    <div class="dropdown mx-3">

                        <button class="user-dropdown-btn dropdown-toggle"
                                type="button"
                                id="userDropdown"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">

                            @if($profileExists)

                                <img src="{{ asset($profilePath) }}"
                                     alt="User Profile"
                                     class="user-navbar-image"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">

                                <i class="bi bi-person-circle user-navbar-icon"
                                   style="display:none;"></i>

                            @else

                                <i class="bi bi-person-circle user-navbar-icon"></i>

                            @endif

                            <span>{{ $user->name }}</span>

                        </button>

                        <ul class="dropdown-menu dropdown-menu-end"
                            aria-labelledby="userDropdown">

                            {{-- ADMIN AND SUPER ADMIN --}}

                            @if($isAdmin)

                                <li>
                                    <a href="{{ route('backend.dashboard') }}"
                                       class="dropdown-item">

                                        <i class="bi bi-speedometer2 me-2"></i>
                                        Admin Panel

                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                            @endif

                            {{-- MY ACCOUNT --}}

                            <li>
                                <a href="{{ route('profile.index') }}"
                                   class="dropdown-item">

                                    <i class="bi bi-grid me-2"></i>
                                    My Account

                                </a>
                            </li>

                            {{-- EDIT PROFILE --}}

                            <li>
                                <a href="{{ route('profile.edit') }}"
                                   class="dropdown-item">

                                    <i class="bi bi-person me-2"></i>
                                    Edit Profile

                                </a>
                            </li>

                            {{-- MY ORDERS: NORMAL USERS ONLY --}}

                            @if(!$isAdmin)

                                <li>
                                    <a href="{{ route('profile.orders') }}"
                                       class="dropdown-item">

                                        <i class="bi bi-bag me-2"></i>
                                        My Orders

                                    </a>
                                </li>

                            @endif

                            {{-- CHANGE PASSWORD --}}

                            <li>
                                <a href="{{ route('profile.password') }}"
                                   class="dropdown-item">

                                    <i class="bi bi-lock me-2"></i>
                                    Change Password

                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            {{-- LOGOUT --}}

                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf

                                    <button type="submit"
                                            class="dropdown-item text-danger">

                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Logout

                                    </button>
                                </form>
                            </li>

                        </ul>

                    </div>

                @endguest

            </div>

        </div>

    </nav>

    <!-- MAIN CONTENT -->

    <main>

        @if(session('order_success'))

            <div class="container mt-3">

                <div class="alert alert-success alert-dismissible fade show"
                     role="alert">

                    <i class="bi bi-check-circle-fill me-2"></i>

                    {{ session('order_success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                    </button>

                </div>

            </div>

        @endif

        @yield('content')

    </main>

    <!-- FOOTER -->

    <footer class="footer">

        <div class="footer-box">

            <!-- ABOUT -->

            <div class="footer-item" id="about">

                <h3>About Us</h3>

                <p>Welcome to Bike Shop.</p>

                <p>Your trusted online shopping store.</p>

            </div>

            <!-- CONTACT -->

            <div class="footer-item">

                <h3>Contact</h3>

                <p>
                    <i class="bi bi-telephone"></i>
                    Phone: 09-987333527
                </p>

                <p>
                    <i class="bi bi-envelope"></i>
                    Email: solomon2512006@gmail.com
                </p>

            </div>

            <!-- OPENING HOURS -->

            <div class="footer-item">

                <h3>Opening Hours</h3>

                <p>Monday - Friday</p>

                <p>9:00 AM - 5:00 PM</p>

            </div>

            <!-- ADDRESS -->

            <div class="footer-item">

                <h3>Address</h3>

                <div class="footer-address">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>
                        No. 39, Nyi Nyut Yay Street,
                        Yangon, Myanmar
                    </span>
                </div>

            </div>

        </div>

        <div class="copyright">
            Copyright &copy; Bike Shop 2026
        </div>

    </footer>

    <!-- JQUERY -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- BOOTSTRAP JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- THEME JS -->

    <script src="{{ asset('front-assets/js/scripts.js') }}"></script>

    <!-- CART JAVASCRIPT -->

    <script>

        $(document).ready(function () {

            // Get Cart Items

            function getCartItems() {

                try {

                    let items = JSON.parse(
                        localStorage.getItem("shops") || "[]"
                    );

                    return Array.isArray(items) ? items : [];

                } catch (error) {

                    console.error("Cart data error:", error);

                    return [];

                }

            }

            // Save Cart Items

            function saveCartItems(items) {

                localStorage.setItem(
                    "shops",
                    JSON.stringify(items)
                );

                updateCartCount();

            }

            // Update Cart Count

            function updateCartCount() {

                let items = getCartItems();

                let total = 0;

                $.each(items, function (i, item) {

                    total += Math.max(0, Number(item.qty) || 0);

                });

                $("#item-count").text(total);

            }

            // Add To Cart

            $(document).on("click", ".addToCart", function (e) {

                e.preventDefault();

                let id = $(this).attr("data-id");
                let name = $(this).attr("data-name");
                let price = Number($(this).attr("data-price"));

                let discount = Number(
                    $(this).attr("data-discount")
                ) || 0;

                let image = $(this).attr("data-image") || "";

                if (
                    !id ||
                    !name ||
                    !Number.isFinite(price) ||
                    price < 0
                ) {

                    console.error("Product information is missing!");

                    return;

                }

                let items = getCartItems();

                let existing = items.find(function (item) {

                    return String(item.id) === String(id);

                });

                if (existing) {

                    existing.qty = (Number(existing.qty) || 0) + 1;

                } else {

                    items.push({

                        id: id,
                        name: name,
                        price: price,
                        discount: discount,
                        image: image,
                        qty: 1

                    });

                }

                saveCartItems(items);

            });

            // Initial Cart Count

            updateCartCount();

            // Clear Cart After Successful Order

            @if(session('order_success'))

                localStorage.removeItem("shops");

                updateCartCount();

            @endif

        });

    </script>

    <!-- PAGE SCRIPTS -->

    @yield('scripts')

</body>
</html>
