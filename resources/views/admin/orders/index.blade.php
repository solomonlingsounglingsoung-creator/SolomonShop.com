
@extends('layouts.admin')

@section('content')

<style>
    .orders-wrapper {
        min-height: 100vh;
        padding: 30px 20px;
        background: linear-gradient(135deg, #5e6060, #bfbaba, #141414);
    }

    .orders-title {
        color: #fff;
        font-weight: 700;
        font-size: 30px;
    }

    .orders-subtitle {
        color: #e8e8e8;
        margin-top: 5px;
    }

    .orders-card {
        background: #fff;
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .2);
    }

    .orders-card-header {
        background: #030f29;
        color: #fff;
        padding: 18px 22px;
        font-size: 18px;
        font-weight: 600;
    }

    .orders-table {
        margin-bottom: 0;
        vertical-align: middle;
        min-width: 750px;
    }

    .orders-table thead th {
        background: #030f29;
        color: #fff;
        padding: 15px 12px;
        white-space: nowrap;
        font-size: 14px;
    }

    .orders-table tbody td {
        padding: 14px 12px;
        color: #333;
        font-size: 14px;
    }

    .orders-table tbody tr:hover {
        background: #f1f6ff;
    }

    .orders-table .badge {
        padding: 8px 13px;
        font-size: 12px;
        border-radius: 20px;
    }

    .order-btn {
        background: #087cff;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 7px 15px;
        text-decoration: none;
        transition: .3s;
    }

    .order-btn:hover {
        background: #0056b3;
        color: #fff;
    }

    .order-nav-btn {
        border-radius: 7px;
        padding: 9px 15px;
        margin: 3px;
        font-size: 13px;
        font-weight: 500;
    }

    .orders-breadcrumb {
        background: rgba(255, 255, 255, .15);
        padding: 12px 18px;
        border-radius: 8px;
    }

    .orders-breadcrumb a {
        color: #fff;
        text-decoration: none;
    }

    .orders-breadcrumb .active {
        color: #ddd;
    }

    .orders-empty {
        padding: 35px !important;
        text-align: center;
        color: #777 !important;
    }

    @media (max-width: 768px) {
        .orders-wrapper {
            padding: 20px 10px;
        }

        .orders-title {
            font-size: 24px;
        }

        .orders-nav {
            margin-top: 15px;
            float: none !important;
        }

        .orders-nav a {
            display: inline-block;
            margin: 3px 2px;
        }

        .orders-card-header {
            font-size: 16px;
        }
    }
</style>

<div class="orders-wrapper">

    <div class="container-fluid px-2">

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" id="success-alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Page Heading --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

            <div>
                <h1 class="orders-title mt-2">
                    @if(Request::is('backend/orderAccept'))
                        Order Accept
                    @elseif(Request::is('backend/orderComplete'))
                        Order Complete
                    @else
                        Order Lists
                    @endif
                </h1>

                <p class="orders-subtitle">
                    Manage and view customer orders
                </p>
            </div>

            <div class="orders-nav">
                <a href="{{ route('backend.orders') }}"
                   class="btn btn-secondary order-nav-btn">
                    <i class="fas fa-list me-1"></i> Order List
                </a>

                <a href="{{ route('backend.orderAccept') }}"
                   class="btn btn-primary order-nav-btn">
                    <i class="fas fa-check me-1"></i> Order Accept
                </a>

                <a href="{{ route('backend.ordercomplete') }}"
                   class="btn btn-success order-nav-btn">
                    <i class="fas fa-flag-checkered me-1"></i> Order Complete
                </a>

                <a href="{{ route('shop') }}"
                   class="btn btn-light order-nav-btn">
                    <i class="fas fa-home me-1"></i> Home
                </a>
            </div>

        </div>

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb orders-breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('backend.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">
                    Orders
                </li>
            </ol>
        </nav>

        {{-- Orders Table --}}
        <div class="orders-card">

            <div class="orders-card-header">
                <i class="fas fa-shopping-cart me-2"></i>
                Order Lists
            </div>

            <div class="card-body p-3">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover orders-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Voucher No</th>
                                <th>User Name</th>
                                <th>Status</th>
                                <th>Payment Method</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($order_data as $order)

                                @if($order != null)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <strong>
                                                {{ $order->voucher_no ?? 'N/A' }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $order->user?->name ?? 'Guest / Unknown User' }}
                                        </td>

                                        <td>
                                            @if($order->status == 'Pending')
                                                <span class="badge bg-secondary">
                                                    Pending
                                                </span>

                                            @elseif($order->status == 'Accept')
                                                <span class="badge bg-primary">
                                                    Accept
                                                </span>

                                            @elseif($order->status == 'Complete')
                                                <span class="badge bg-success">
                                                    Complete
                                                </span>

                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ $order->status ?? 'Unknown' }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $order->payment?->name ?? 'Not Selected' }}
                                        </td>

                                        <td class="text-center">
                                            <a href="{{ route('backend.orders.detail', $order->voucher_no) }}"
                                               class="order-btn">
                                                <i class="fas fa-eye me-1"></i>
                                                Details
                                            </a>
                                        </td>
                                    </tr>

                                @endif

                            @empty

                                <tr>
                                    <td colspan="6" class="orders-empty">
                                        <i class="fas fa-box-open fa-2x mb-2"></i>
                                        <p class="mb-0">No orders found.</p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Automatically hide success message after 3 seconds
        const successAlert = document.getElementById('success-alert');

        if (successAlert) {
            setTimeout(function () {
                const alert = bootstrap.Alert.getOrCreateInstance(successAlert);
                alert.close();
            }, 3000);
        }

    });
</script>
@endsection
