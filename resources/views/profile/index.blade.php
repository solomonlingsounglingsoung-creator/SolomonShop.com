
@extends('layouts.front')

@section('title', 'My Account')

@section('content')

<style>

/* ==============================
   PAGE TITLE
============================== */

.account-title {
    color: #000000;
    font-size: 30px;
    font-weight: 800;
    letter-spacing: -0.5px;
}

.account-subtitle {
    color: #000000;
    font-size: 14px;
}

/* ==============================
   SIDEBAR
============================== */

.account-sidebar {
    border: none;
    border-radius: 18px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 15px 40px rgba(0,0,0,0.25);
    transition: 0.3s;
}

.account-sidebar:hover {
    box-shadow: 0 20px 50px rgba(0,0,0,0.35);
}

.profile-section {
    background: #030f29;
    color: white;
    padding: 35px 20px;
}

.profile-image,
.profile-avatar {
    width: 115px;
    height: 115px;
    border: 4px solid rgba(255,255,255,0.9);
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

.profile-image {
    object-fit: cover;
}

.profile-avatar {
    font-size: 42px;
    font-weight: 700;
    background: #087cff;
    color: white;
}

.profile-section h5 {
    font-size: 19px;
    font-weight: 700;
}

.profile-section p {
    color: #cbd5e1;
}

.account-menu {
    padding: 12px;
}

.account-menu .list-group-item {
    border: none;
    border-radius: 10px;
    padding: 13px 15px;
    margin-bottom: 5px;
    color: #344054;
    font-weight: 600;
    font-size: 14px;
    transition: 0.25s;
}

.account-menu .list-group-item i {
    width: 22px;
    color: #087cff;
    font-size: 16px;
}

.account-menu .list-group-item:hover {
    background: #edf5ff;
    color: #087cff;
    transform: translateX(4px);
}

.account-menu .logout-btn {
    color: #dc3545 !important;
}

.account-menu .logout-btn i {
    color: #dc3545 !important;
}

.account-menu .logout-btn:hover {
    background: #fff0f0;
}

/* ==============================
   GENERAL CARDS
============================== */

.account-card,
.stat-card {
    background: #fff;
    border: none;
    border-radius: 18px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.20);
    overflow: hidden;
    transition: 0.3s;
}

.account-card:hover,
.stat-card:hover {
    box-shadow: 0 18px 45px rgba(0,0,0,0.28);
}

.account-card .card-body {
    padding: 25px;
}

/* ==============================
   WELCOME CARD
============================== */

.welcome-card {
    background: linear-gradient(120deg, #030f29, #123c79);
    color: white;
    position: relative;
    overflow: hidden;
}

.welcome-card::after {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    right: -70px;
    top: -100px;
    border: 30px solid rgba(255,255,255,0.06);
    border-radius: 50%;
}

.welcome-card h4 {
    font-size: 25px;
    font-weight: 800;
}

.welcome-card p {
    color: #d4e3f8;
    font-size: 14px;
}

/* ==============================
   STATISTICS
============================== */

.stat-label {
    color: #718096;
    font-size: 14px;
    font-weight: 600;
}

.stat-number {
    color: #030f29;
    font-size: 29px;
    font-weight: 800;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 25px;
}

.stat-icon.blue {
    background: #e8f2ff;
    color: #087cff;
}

.stat-icon.green {
    background: #e8f9ef;
    color: #198754;
}

/* ==============================
   INFORMATION
============================== */

.account-card-header {
    background: #fff;
    padding: 20px 25px;
    border-bottom: 1px solid #edf0f5;
}

.account-card-header h5 {
    color: #030f29;
    font-size: 17px;
    font-weight: 800;
    margin: 0;
}

.info-box {
    background: #f8faff;
    border: 1px solid #edf1f8;
    border-radius: 12px;
    padding: 16px;
    height: 100%;
    transition: 0.2s;
}

.info-box:hover {
    border-color: #087cff;
    background: #f1f7ff;
}

.info-label {
    color: #8491a5;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 7px;
}

.info-value {
    color: #030f29;
    font-size: 15px;
    font-weight: 700;
    margin: 0;
    word-break: break-word;
}

/* ==============================
   RECENT ORDERS
============================== */

.order-item {
    padding: 20px 10px;
    border-bottom: 1px solid #edf0f5;
    transition: 0.2s;
}

.order-item:last-child {
    border-bottom: none;
}

.order-item:hover {
    background: #f8faff;
}

.order-number {
    color: #030f29;
    font-size: 15px;
    font-weight: 800;
}

.order-date {
    color: #8994a5;
    font-size: 12px;
}

.order-price {
    color: #087cff;
    font-size: 16px;
    font-weight: 800;
}

.order-status {
    font-size: 11px;
    font-weight: 700;
    padding: 7px 12px;
    border-radius: 30px;
    display: inline-block;
}

.empty-orders {
    padding: 45px 15px;
}

.empty-orders i {
    color: #cbd5e1;
}

.empty-orders h5 {
    color: #030f29;
}

/* ==============================
   BUTTONS
============================== */

.btn-shop {
    background: #087cff;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 11px 22px;
    font-weight: 600;
    transition: 0.25s;
}

.btn-shop:hover {
    background: #030f29;
    color: white;
    transform: translateY(-2px);
}

.btn-view-orders {
    border: 1px solid #087cff;
    color: #087cff;
    border-radius: 8px;
    font-weight: 600;
    padding: 7px 15px;
}

.btn-view-orders:hover {
    background: #087cff;
    color: white;
}

/* ==============================
   RESPONSIVE
============================== */

@media(max-width: 991px) {
    .account-page {
        padding: 35px 0;
    }

    .account-title {
        font-size: 25px;
    }
}

@media(max-width: 576px) {
    .account-card .card-body {
        padding: 18px;
    }

    .welcome-card h4 {
        font-size: 21px;
    }

    .stat-number {
        font-size: 24px;
    }

    .profile-section {
        padding: 28px 15px;
    }

    .order-price {
        font-size: 14px;
    }
}
</style>
<br>
<div class="account-page">

    <div class="container">

        {{-- PAGE TITLE --}}
        <div class="mb-4">
            <h2 class="account-title mb-1">
                My Account
            </h2>
            <p class="account-subtitle mb-0">
                Manage your personal information and orders.
            </p>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">

            {{-- SIDEBAR --}}
            <div class="col-lg-3">

                <div class="account-sidebar">

                    {{-- PROFILE SECTION --}}
                    <div class="profile-section text-center">

                        @if($user->profile && file_exists(public_path(ltrim($user->profile, '/'))))

                            <img
                                src="{{ asset($user->profile) }}"
                                class="rounded-circle profile-image mb-3"
                                alt="Profile Image">

                        @else

                            <div class="rounded-circle profile-avatar mx-auto mb-3 d-flex align-items-center justify-content-center">
                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                            </div>

                        @endif

                        <h5 class="mb-1">
                            {{ $user->name }}
                        </h5>

                        <p class="small mb-0">
                            {{ $user->email }}
                        </p>

                    </div>

                    {{-- SIDEBAR MENU --}}
                    <div class="account-menu list-group list-group-flush">

                        <a href="{{ route('profile.edit') }}"
                           class="list-group-item list-group-item-action">

                            <i class="fas fa-user"></i>
                            My Profile

                        </a>

                        <a href="{{ route('profile.orders') }}"
                           class="list-group-item list-group-item-action">

                            <i class="fas fa-shopping-bag"></i>
                            My Orders

                        </a>

                        <a href="{{ route('profile.edit') }}#address"
                           class="list-group-item list-group-item-action">

                            <i class="fas fa-map-marker-alt"></i>
                            My Address

                        </a>

                        <a href="{{ route('profile.password') }}"
                           class="list-group-item list-group-item-action">

                            <i class="fas fa-lock"></i>
                            Change Password

                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                class="list-group-item list-group-item-action logout-btn w-100 text-start border-0">

                                <i class="fas fa-sign-out-alt"></i>
                                Logout

                            </button>
                        </form>

                    </div>

                </div>

            </div>

            {{-- MAIN CONTENT --}}
            <div class="col-lg-9">

                {{-- WELCOME CARD --}}
                <div class="account-card welcome-card mb-4">

                    <div class="card-body p-4">

                        <h4>
                            Welcome, {{ $user->name }}!
                        </h4>

                        <p class="mb-0">
                            Welcome to your Bike Shop account.
                            Manage your profile and orders here.
                        </p>

                    </div>

                </div>

                {{-- OVERVIEW CARDS --}}
                <div class="row g-3 mb-4">

                    {{-- TOTAL ORDERS --}}
                    <div class="col-md-6">

                        <div class="stat-card">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>
                                        <p class="stat-label mb-2">
                                            Total Orders
                                        </p>

                                        <h2 class="stat-number mb-0">
                                            {{ $totalOrders ?? 0 }}
                                        </h2>
                                    </div>

                                    <div class="stat-icon blue">
                                        <i class="fas fa-shopping-bag"></i>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ACCOUNT STATUS --}}
                    <div class="col-md-6">

                        <div class="stat-card">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>
                                        <p class="stat-label mb-2">
                                            Account Status
                                        </p>

                                        <h2 class="stat-number text-success mb-0">
                                            Active
                                        </h2>
                                    </div>

                                    <div class="stat-icon green">
                                        <i class="fas fa-user-check"></i>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- PERSONAL INFORMATION --}}
                <div class="account-card mb-4">

                    <div class="account-card-header">
                        <h5>
                            <i class="fas fa-id-card text-primary me-2"></i>
                            Personal Information
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="info-box">
                                    <div class="info-label">Full Name</div>
                                    <p class="info-value">{{ $user->name }}</p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-box">
                                    <div class="info-label">Email Address</div>
                                    <p class="info-value">{{ $user->email }}</p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-box">
                                    <div class="info-label">Phone Number</div>
                                    <p class="info-value">
                                        {{ $user->phone ?: 'Not provided' }}
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-box">
                                    <div class="info-label">Address</div>
                                    <p class="info-value">
                                        {{ $user->address ?: 'Not provided' }}
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- RECENT ORDERS --}}
                <div class="account-card">

                    <div class="account-card-header">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <h5>
                                <i class="fas fa-shopping-bag text-primary me-2"></i>
                                Recent Orders
                            </h5>

                            <a href="{{ route('profile.orders') }}"
                               class="btn btn-sm btn-view-orders">

                                View All

                            </a>

                        </div>

                    </div>

                    <div class="card-body p-4">

                        @forelse($orders as $order)

                            @php
                                $status = $order->order_status ?? $order->status ?? 'Pending';

                                $statusClass = match(strtolower($status)) {
                                    'completed' => 'bg-success text-white',
                                    'cancelled' => 'bg-danger text-white',
                                    'processing' => 'bg-info text-dark',
                                    default => 'bg-warning text-dark',
                                };

                                $orderTotal = $order->total_price ?? $order->total ?? 0;
                            @endphp

                            <div class="order-item">

                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                                    {{-- ORDER INFORMATION --}}
                                    <div>

                                        <div class="order-number">
                                            Order #{{ $order->id }}
                                        </div>

                                        <div class="order-date mt-2">
                                            <i class="far fa-calendar-alt me-1"></i>

                                            {{ $order->created_at
                                                ? $order->created_at->format('d M Y')
                                                : 'Date unavailable' }}
                                        </div>

                                        @if($order->voucher_no)
                                            <div class="text-muted small mt-1">
                                                Voucher: {{ $order->voucher_no }}
                                            </div>
                                        @endif

                                    </div>

                                    {{-- ORDER PRICE AND STATUS --}}
                                    <div class="text-end">

                                        <div class="order-price">
                                            {{ number_format((float)$orderTotal) }} MMK
                                        </div>

                                        <div class="mt-2">
                                            <span class="order-status {{ $statusClass }}">
                                                {{ $status }}
                                            </span>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        @empty

                            {{-- NO ORDERS --}}
                            <div class="empty-orders text-center">

                                <i class="fas fa-shopping-bag fs-1"></i>

                                <h5 class="mt-3 fw-bold">
                                    No Orders Yet
                                </h5>

                                <p class="text-muted">
                                    You haven't placed any orders yet.
                                    Start shopping to see your orders here.
                                </p>

                                <a href="{{ route('shop') }}" class="btn btn-shop">
                                    <i class="fas fa-shopping-cart me-2"></i>
                                    Start Shopping
                                </a>

                            </div>

                        @endforelse

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection
