
@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')

<style>

/* =====================================
   TREK ADMIN DASHBOARD
===================================== */

html,
body {
    min-height: 100%;
}

body {
    background: linear-gradient(
        135deg,
        #5e6060,
        #bfbaba,
        #141414
    ) !important;
    background-attachment: fixed !important;
}

#layoutSidenav,
#layoutSidenav_content,
#layoutSidenav_content main {
    background: transparent !important;
}

#layoutSidenav_content {
    min-height: 100vh;
}

/* DASHBOARD WRAPPER */

.dashboard-wrapper {
    min-height: 100vh;
    padding: 25px 20px;
    background: transparent !important;
    color: #222;
}

/* HEADER */

.dashboard-heading {
    background: linear-gradient(135deg, #030f29, #087cff);
    padding: 35px;
    border-radius: 16px;
    color: white;
    margin-bottom: 25px;
    box-shadow: 0 10px 25px rgba(3,15,41,0.2);
}

.dashboard-heading h1 {
    font-size: 32px;
    font-weight: 800;
    margin-bottom: 10px;
}

.dashboard-heading p {
    color: #dce8ff;
    font-size: 15px;
    margin: 0;
}

/* BREADCRUMB */

.dashboard-breadcrumb {
    background: rgba(255,255,255,0.92);
    padding: 12px 18px;
    border-radius: 8px;
    margin-bottom: 25px;
}

.dashboard-breadcrumb a {
    color: #087cff;
    text-decoration: none;
    font-weight: 600;
}

/* WELCOME */

.dashboard-welcome {
    font-size: 20px;
    font-weight: 800;
    color: #030f29;
    margin-bottom: 22px;
}

/* STATISTICS */

.dashboard-stat {
    border: none;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 25px;
    color: white;
    transition: all 0.3s ease;
    box-shadow: 0 5px 18px rgba(0,0,0,0.15);
}

.dashboard-stat:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.25);
}

.dashboard-stat .card-body {
    padding: 25px;
}

.dashboard-stat h5 {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 15px;
}

.dashboard-stat h2 {
    font-size: 35px;
    font-weight: 800;
    margin: 0;
    word-break: break-word;
}

.dashboard-stat .stat-icon {
    font-size: 38px;
    opacity: 0.8;
}

.dashboard-stat .card-footer {
    background: rgba(0,0,0,0.15);
    border: none;
    padding: 13px 22px;
}

.dashboard-stat .card-footer a {
    color: white;
    text-decoration: none;
    font-weight: 600;
}

.dashboard-stat .card-footer a:hover {
    text-decoration: underline;
}

/* CARD COLORS */

.stat-items {
    background: linear-gradient(135deg,#030f29,#087cff);
}

.stat-categories {
    background: linear-gradient(135deg,#087f5b,#20bf83);
}

.stat-orders {
    background: linear-gradient(135deg,#d97706,#f5a623);
}

.stat-payments {
    background: linear-gradient(135deg,#b91c1c,#ef4444);
}

/* QUICK ACCESS */

.quick-access-card {
    background: #fff;
    border: none;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    margin-bottom: 30px;
}

.quick-access-card .card-header {
    background: #030f29;
    color: white;
    padding: 18px 22px;
    font-size: 17px;
    font-weight: 700;
    border: none;
}

.quick-access-card .card-body {
    background: #fff;
    padding: 25px;
}

/* QUICK BUTTONS */

.quick-btn {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 17px 12px;
    border-radius: 10px;
    text-decoration: none;
    color: white;
    font-size: 15px;
    font-weight: 700;
    transition: all 0.3s ease;
}

.quick-btn:hover {
    color: white;
    transform: translateY(-4px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.2);
}

.quick-btn-items {
    background: #023fc3;
}

.quick-btn-categories {
    background: #087f5b;
}

.quick-btn-orders {
    background: #d97706;
}

.quick-btn-payments {
    background: #dc2626;
}

/* RESPONSIVE */

@media (max-width: 768px) {

    .dashboard-wrapper {
        padding: 18px 12px;
    }

    .dashboard-heading {
        padding: 25px 20px;
    }

    .dashboard-heading h1 {
        font-size: 25px;
    }

    .dashboard-welcome {
        font-size: 17px;
    }

    .dashboard-stat h2 {
        font-size: 29px;
    }

    .dashboard-stat .card-body {
        padding: 20px;
    }

    .quick-access-card .card-body {
        padding: 18px;
    }
}

@media (max-width: 576px) {

    .dashboard-heading {
        padding: 22px 17px;
    }

    .dashboard-heading h1 {
        font-size: 23px;
    }

    .dashboard-stat .stat-icon {
        font-size: 30px;
    }

    .quick-btn {
        padding: 15px;
        font-size: 14px;
    }
}

</style>


<div class="container-fluid dashboard-wrapper">

    {{-- DASHBOARD HEADER --}}

    <div class="dashboard-heading">

        <h1>
            <i class="fas fa-tachometer-alt me-2"></i>
            Dashboard
        </h1>

        <p>
            Welcome to Bike Shop Admin Panel.
            Manage your bike shop efficiently.
        </p>

    </div>


    {{-- BREADCRUMB --}}

    <ol class="breadcrumb dashboard-breadcrumb">

        <li class="breadcrumb-item">
            <a href="{{ route('shop') }}">Home</a>
        </li>

        <li class="breadcrumb-item active">
            Dashboard
        </li>

    </ol>


    {{-- WELCOME --}}

    <h5 class="dashboard-welcome">
        <i class="fas fa-chart-line me-2"></i>
        Welcome to Bike Shop Admin Panel!
    </h5>


    {{-- STATISTICS CARDS --}}

    <div class="row">

        {{-- ITEMS --}}

        <div class="col-xl-3 col-md-6 col-sm-6">

            <div class="card dashboard-stat stat-items">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h5>Total Items</h5>
                            <h2>{{ $counts['items'] ?? 0 }}</h2>
                        </div>

                        <i class="fas fa-bicycle stat-icon"></i>

                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between align-items-center">

                    <a href="{{ route('backend.items.index') }}">
                        View Items
                    </a>

                    <i class="fas fa-angle-right"></i>

                </div>

            </div>

        </div>


        {{-- CATEGORIES --}}

        <div class="col-xl-3 col-md-6 col-sm-6">

            <div class="card dashboard-stat stat-categories">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h5>Total Categories</h5>
                            <h2>{{ $counts['categories'] ?? 0 }}</h2>
                        </div>

                        <i class="fas fa-tags stat-icon"></i>

                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between align-items-center">

                    <a href="{{ route('backend.categories.index') }}">
                        View Categories
                    </a>

                    <i class="fas fa-angle-right"></i>

                </div>

            </div>

        </div>


        {{-- ORDERS --}}

        <div class="col-xl-3 col-md-6 col-sm-6">

            <div class="card dashboard-stat stat-orders">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h5>Total Orders</h5>
                            <h2>{{ $counts['orders'] ?? 0 }}</h2>
                        </div>

                        <i class="fas fa-shopping-cart stat-icon"></i>

                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between align-items-center">

                    <a href="{{ route('backend.orders') }}">
                        View Orders
                    </a>

                    <i class="fas fa-angle-right"></i>

                </div>

            </div>

        </div>


        {{-- PAYMENTS --}}

        <div class="col-xl-3 col-md-6 col-sm-6">

            <div class="card dashboard-stat stat-payments">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h5>Total Payments</h5>
                            <h2>{{ $counts['payments'] ?? 0 }}</h2>
                        </div>

                        <i class="fas fa-money-bill-wave stat-icon"></i>

                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between align-items-center">

                    <a href="{{ route('backend.payments.index') }}">
                        View Payments
                    </a>

                    <i class="fas fa-angle-right"></i>

                </div>

            </div>

        </div>

    </div>


    {{-- QUICK ACCESS --}}

    <div class="card quick-access-card">

        <div class="card-header">

            <i class="fas fa-th-large me-2"></i>
            Quick Access

        </div>

        <div class="card-body">

            <div class="row">

                {{-- MANAGE ITEMS --}}

                <div class="col-lg-6 col-md-6 mb-3">

                    <a href="{{ route('backend.items.index') }}"
                       class="quick-btn quick-btn-items">

                        <i class="fas fa-bicycle"></i>
                        Manage Items

                    </a>

                </div>


                {{-- MANAGE CATEGORIES --}}

                <div class="col-lg-6 col-md-6 mb-3">

                    <a href="{{ route('backend.categories.index') }}"
                       class="quick-btn quick-btn-categories">

                        <i class="fas fa-tags"></i>
                        Manage Categories

                    </a>

                </div>


                {{-- MANAGE ORDERS --}}

                <div class="col-lg-6 col-md-6 mb-3">

                    <a href="{{ route('backend.orders') }}"
                       class="quick-btn quick-btn-orders">

                        <i class="fas fa-shopping-cart"></i>
                        Manage Orders

                    </a>

                </div>


                {{-- MANAGE PAYMENTS --}}

                <div class="col-lg-6 col-md-6 mb-3">

                    <a href="{{ route('backend.payments.index') }}"
                       class="quick-btn quick-btn-payments">

                        <i class="fas fa-money-bill-wave"></i>
                        Manage Payments

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
