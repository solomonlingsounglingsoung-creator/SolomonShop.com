
@extends('layouts.admin')

@section('content')

<style>
    .order-detail-wrapper {
        min-height: 100vh;
        padding: 30px 20px;
        background: linear-gradient(135deg, #5e6060, #bfbaba, #141414);
    }

    .detail-title {
        color: #fff;
        font-size: 30px;
        font-weight: 700;
    }

    .detail-subtitle {
        color: #e8e8e8;
    }

    .detail-breadcrumb {
        background: rgba(255, 255, 255, .15);
        padding: 12px 18px;
        border-radius: 8px;
    }

    .detail-breadcrumb a {
        color: #fff;
        text-decoration: none;
    }

    .detail-breadcrumb .active {
        color: #ddd;
    }

    .detail-card {
        background: #fff;
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .2);
    }

    .detail-card-header {
        background: #030f29;
        color: #fff;
        padding: 18px 24px;
        font-size: 18px;
        font-weight: 600;
    }

    .detail-card-body {
        padding: 25px;
    }

    .shop-heading {
        color: #030f29;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .info-box {
        height: 100%;
        background: #f8faff;
        border: 1px solid #e5eaf2;
        border-radius: 12px;
        padding: 22px;
    }

    .info-heading {
        color: #030f29;
        font-weight: 700;
        font-size: 18px;
        border-bottom: 2px solid #087cff;
        padding-bottom: 12px;
        margin-bottom: 18px;
    }

    .info-row {
        display: flex;
        flex-wrap: wrap;
        margin-bottom: 13px;
        font-size: 14px;
    }

    .info-label {
        color: #555;
        font-weight: 700;
        min-width: 125px;
    }

    .info-value {
        color: #222;
        flex: 1;
        overflow-wrap: anywhere;
    }

    .detail-section-title {
        color: #030f29;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .detail-table {
        min-width: 650px;
        vertical-align: middle;
        margin-bottom: 0;
    }

    .detail-table thead th {
        background: #030f29;
        color: #fff;
        padding: 15px;
        white-space: nowrap;
    }

    .detail-table tbody td {
        padding: 14px;
        color: #333;
    }

    .detail-table tfoot th {
        background: #f1f5fb;
        color: #030f29;
        padding: 16px;
        font-size: 15px;
    }

    .payment-slip-box {
        background: #f8faff;
        border: 1px solid #e5eaf2;
        border-radius: 12px;
        padding: 25px;
        text-align: center;
    }

    .payment-slip-image {
        max-width: 100%;
        max-height: 400px;
        object-fit: contain;
        border-radius: 10px;
        border: 1px solid #ddd;
        padding: 5px;
        background: #fff;
        transition: .3s;
    }

    .payment-slip-image:hover {
        transform: scale(1.02);
    }

    .status-action-area {
        background: #f8faff;
        border: 1px solid #e5eaf2;
        border-radius: 12px;
        padding: 25px;
    }

    .status-action-area .btn {
        min-width: 180px;
        padding: 11px 22px;
        border-radius: 8px;
        font-weight: 600;
    }

    .cancel-btn {
        border-radius: 7px;
        padding: 9px 18px;
    }

    @media (max-width: 768px) {
        .order-detail-wrapper {
            padding: 20px 10px;
        }

        .detail-title {
            font-size: 24px;
        }

        .detail-card-body {
            padding: 15px;
        }

        .info-box {
            padding: 17px;
        }

        .info-label {
            min-width: 110px;
        }

        .shop-heading {
            font-size: 22px;
        }
    }
</style>

<div class="order-detail-wrapper">

    <div class="container-fluid px-2">

        {{-- Page Heading --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

            <div>
                <h1 class="detail-title mt-2">Order Details</h1>
                <p class="detail-subtitle mb-0">
                    View customer information and manage this order
                </p>
            </div>

            <a href="{{ route('backend.orders') }}"
               class="btn btn-danger cancel-btn mt-2">
                <i class="fas fa-arrow-left me-1"></i>
                Back to Orders
            </a>

        </div>

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb detail-breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('backend.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('backend.orders') }}">Orders</a>
                </li>
                <li class="breadcrumb-item active">Order Details</li>
            </ol>
        </nav>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="detail-card mb-4">

            <div class="detail-card-header">
                <i class="fas fa-file-invoice me-2"></i>
                Order Information
            </div>

            <div class="detail-card-body">

                <h2 class="shop-heading text-center mb-2">
                    BIKE SHOP
                </h2>

                <p class="text-center text-muted mb-4">
                    Customer Order Invoice
                </p>

                <hr class="mb-4">

                {{-- Customer and Order Information --}}
                <div class="row g-4 mb-4">

                    {{-- Customer Information --}}
                    <div class="col-lg-6">

                        <div class="info-box">

                            <h5 class="info-heading">
                                <i class="fas fa-user me-2"></i>
                                Customer Information
                            </h5>

                            <div class="info-row">
                                <span class="info-label">Name:</span>
                                <span class="info-value">
                                    {{ $order_first->customer_name ?? $order_first->user?->name ?? 'N/A' }}
                                </span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Email:</span>
                                <span class="info-value">
                                    {{ $order_first->customer_email ?? $order_first->user?->email ?? 'N/A' }}
                                </span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Phone:</span>
                                <span class="info-value">
                                    {{ $order_first->phone ?? $order_first->user?->phone ?? 'N/A' }}
                                </span>
                            </div>

                            <div class="info-row mb-0">
                                <span class="info-label">Voucher No:</span>
                                <span class="info-value fw-bold">
                                    {{ $order_first->voucher_no ?? 'N/A' }}
                                </span>
                            </div>

                        </div>

                    </div>

                    {{-- Order Information --}}
                    <div class="col-lg-6">

                        <div class="info-box">

                            <h5 class="info-heading">
                                <i class="fas fa-shopping-cart me-2"></i>
                                Order Information
                            </h5>

                            <div class="info-row">
                                <span class="info-label">Date:</span>
                                <span class="info-value">
                                    {{ $order_first->created_at?->format('d-m-Y h:i A') ?? 'N/A' }}
                                </span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Address:</span>
                                <span class="info-value">
                                    {{ $order_first->address ?? 'N/A' }}
                                </span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Payment:</span>
                                <span class="info-value">
                                    {{ $order_first->payment?->name ?? 'N/A' }}
                                </span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Order Status:</span>
                                <span class="info-value">
                                    @php
                                        $status = $order_first->status ?? 'Pending';
                                    @endphp

                                    @if($status == 'Pending')
                                        <span class="badge bg-secondary">Pending</span>
                                    @elseif($status == 'Accept')
                                        <span class="badge bg-primary">Accept</span>
                                    @elseif($status == 'Complete')
                                        <span class="badge bg-success">Complete</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $status }}</span>
                                    @endif
                                </span>
                            </div>

                            <div class="info-row mb-0">
                                <span class="info-label">Payment Status:</span>
                                <span class="info-value">
                                    {{ $order_first->payment_status ?? 'Pending' }}
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

                <hr class="my-4">

                {{-- Order Products --}}
                <h5 class="detail-section-title">
                    <i class="fas fa-box me-2"></i>
                    Order Products
                </h5>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover detail-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Item Name</th>
                                <th class="text-end">Price</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($orders as $order)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <strong>
                                            {{ $order->item?->name ?? 'Product not available' }}
                                        </strong>
                                    </td>

                                    <td class="text-end">
                                        {{ number_format((float) $order->price, 2) }} MMK
                                    </td>

                                    <td class="text-center">
                                        {{ $order->quantity }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format((float) $order->subtotal, 2) }} MMK
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-box-open fa-2x mb-2"></i>
                                        <div>No order items found.</div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">
                                    Total Amount
                                </th>

                                <th class="text-end">
                                    {{ number_format((float) ($order_first->total_price ?? $order_first->total ?? 0), 2) }} MMK
                                </th>
                            </tr>
                        </tfoot>

                    </table>

                </div>

                <hr class="my-4">

                {{-- Payment Slip --}}
                <h5 class="detail-section-title text-center">
                    <i class="fas fa-receipt me-2"></i>
                    Payment Slip
                </h5>

                <div class="row justify-content-center">

                    <div class="col-lg-7 col-md-9">

                        <div class="payment-slip-box">

                            @if($order_first->payment_slip)

                                <a href="{{ asset('storage/' . $order_first->payment_slip) }}"
                                   target="_blank"
                                   rel="noopener noreferrer">

                                    <img
                                        src="{{ asset('storage/' . $order_first->payment_slip) }}"
                                        alt="Payment Slip"
                                        class="payment-slip-image"
                                    >

                                </a>

                                <p class="text-muted mt-3 mb-0">
                                    <i class="fas fa-search-plus me-1"></i>
                                    Click the image to view full size.
                                </p>

                            @else

                                <div class="text-muted py-4">
                                    <i class="fas fa-image fa-3x mb-3"></i>
                                    <p class="mb-0">No payment slip uploaded.</p>
                                </div>

                            @endif

                        </div>

                    </div>

                </div>

                <hr class="my-4">

                {{-- Order Status Update --}}
                <div class="status-action-area text-center">

                    <h5 class="detail-section-title">
                        <i class="fas fa-tasks me-2"></i>
                        Manage Order Status
                    </h5>

                    <form action="{{ route('backend.orders.status', $order_first->voucher_no) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        @if($order_first->status == 'Pending')

                            <input type="hidden" name="status" value="Accept">

                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check me-2"></i>
                                Accept Order
                            </button>

                        @elseif($order_first->status == 'Accept')

                            <input type="hidden" name="status" value="Complete">

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check-double me-2"></i>
                                Complete Order
                            </button>

                        @elseif($order_first->status == 'Complete')

                            <button type="button" class="btn btn-secondary" disabled>
                                <i class="fas fa-check-circle me-2"></i>
                                Order Completed
                            </button>

                        @else

                            <button type="button" class="btn btn-secondary" disabled>
                                Unknown Order Status
                            </button>

                        @endif

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
