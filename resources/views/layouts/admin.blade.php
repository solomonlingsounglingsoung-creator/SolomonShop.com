
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <meta name="description" content="Bike Shop Admin Dashboard" />
    <meta name="author" content="Bike Shop" />

    <title>@yield('title', 'Admin Dashboard - Bike Shop')</title>

    {{-- Simple Datatables CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css"
          rel="stylesheet" />

    {{-- Admin CSS --}}
    <link href="{{ asset('admin-assets/css/styles.css') }}"
          rel="stylesheet" />

    {{-- Font Awesome --}}
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"
            crossorigin="anonymous"></script>

    @yield('style')

</head>

<body class="sb-nav-fixed">

    {{-- TOP NAVBAR --}}
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">

        {{-- BRAND --}}
        <a class="navbar-brand ps-3" href="{{ route('backend.dashboard') }}">
            BIKE SHOP
        </a>

        {{-- SIDEBAR TOGGLE --}}
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0"
                id="sidebarToggle"
                type="button">
            <i class="fas fa-bars"></i>
        </button>

        {{-- SEARCH --}}
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">

            <div class="input-group">

                <input class="form-control"
                       type="text"
                       placeholder="Search for..."
                       aria-label="Search for..." />

                <button class="btn btn-primary" type="button">
                    <i class="fas fa-search"></i>
                </button>

            </div>

        </form>

        {{-- ADMIN PROFILE DROPDOWN --}}
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">

            <li class="nav-item dropdown">

                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                   id="navbarDropdown"
                   href="#"
                   role="button"
                   data-bs-toggle="dropdown"
                   aria-expanded="false">

                    {{-- ADMIN PROFILE IMAGE --}}
                    @if(auth()->check() && auth()->user()->profile &&
                        file_exists(public_path(ltrim(auth()->user()->profile, '/'))))

                        <img
                            src="{{ asset(auth()->user()->profile) }}"
                            width="32"
                            height="32"
                            class="rounded-circle border"
                            style="object-fit:cover;"
                            alt="Admin Profile">

                    @else

                        <i class="fas fa-user-circle fa-lg"></i>

                    @endif

                    <span class="d-none d-md-inline">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </span>

                </a>

                {{-- DROPDOWN MENU --}}
                <ul class="dropdown-menu dropdown-menu-end shadow"
                    aria-labelledby="navbarDropdown">

                    @auth

                        {{-- ADMIN INFORMATION --}}
                        <li class="px-3 py-2">

                            <strong>
                                {{ auth()->user()->name }}
                            </strong>

                            <div class="small text-muted">
                                {{ auth()->user()->email }}
                            </div>

                        </li>

                    @endauth

                    <li>
                        <hr class="dropdown-divider" />
                    </li>

                    {{-- MY PROFILE --}}
                    <li>
                        <a class="dropdown-item"
                           href="{{ route('profile.edit') }}">

                            <i class="fas fa-user me-2"></i>
                            My Profile

                        </a>
                    </li>

                    {{-- CHANGE PASSWORD --}}
                    <li>
                        <a class="dropdown-item"
                           href="{{ route('profile.password') }}">

                            <i class="fas fa-lock me-2"></i>
                            Change Password

                        </a>
                    </li>

                    <li>
                        <hr class="dropdown-divider" />
                    </li>

                    {{-- LOGOUT --}}
                    <li>

                        <form action="{{ route('logout') }}"
                              method="POST">

                            @csrf

                            <button type="submit"
                                    class="dropdown-item text-danger">

                                <i class="fas fa-sign-out-alt me-2"></i>
                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </li>

        </ul>

    </nav>


    {{-- SIDEBAR LAYOUT --}}
    <div id="layoutSidenav">

        {{-- SIDEBAR --}}
        <div id="layoutSidenav_nav">

            <nav class="sb-sidenav accordion sb-sidenav-dark"
                 id="sidenavAccordion">

                <div class="sb-sidenav-menu">

                    <div class="nav">

                        {{-- CORE --}}
                        <div class="sb-sidenav-menu-heading">
                            Core
                        </div>

                        <a class="nav-link"
                           href="{{ route('backend.dashboard') }}">

                            <div class="sb-nav-link-icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </div>

                            Dashboard

                        </a>
                        

                        {{-- INTERFACE --}}
                        <div class="sb-sidenav-menu-heading">
                            Interface
                        </div>

                        {{-- Add your Items, Categories, Orders links here --}}

                    </div>

                </div>

                {{-- SIDEBAR FOOTER --}}
                <div class="sb-sidenav-footer">

                    <div class="small">
                        Logged in as:
                    </div>

                    <strong>
                        {{ auth()->user()->name ?? 'Admin' }}
                    </strong>

                </div>

            </nav>

        </div>


        {{-- MAIN CONTENT --}}
        <div id="layoutSidenav_content">

            <main>
                @yield('content')
            </main>

            {{-- FOOTER --}}
            <footer class="py-4 bg-light mt-auto">

                <div class="container-fluid px-4">

                    <div class="d-flex align-items-center justify-content-between small">

                        <div class="text-muted">
                            Copyright &copy;  BIKE SHOP 2026
                        </div>

                        <div>
                            <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>

                    </div>

                </div>

            </footer>

        </div>

    </div>


    {{-- JAVASCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
            crossorigin="anonymous"></script>

    <script src="{{ asset('admin-assets/js/scripts.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
            crossorigin="anonymous"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>


    @yield('script')

</body>
</html>
