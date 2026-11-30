
@extends('layouts.front')

@section('title', 'My Orders - Bike Shop')

@section('content')

<style>

/* ==============================
   ORDERS PAGE
============================== */

.orders-page {
    width: 100%;
    min-height: 75vh;
    padding: 55px 15px;
    background: linear-gradient(
        135deg,
        #5e6060,
        #bfbaba,
        #141414
    );
}

/* ==============================
   PAGE TITLE
============================== */

.orders-title {
    color: #000000;
    font-size: 30px;
    font-weight: 800;
    margin-bottom: 28px;
}

.orders-title i {
    color: #07083d;
}

/* ==============================
   MAIN CARD
============================== */

.orders-card {
    background: #ffffff;
    border: none;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,0.25);
    transition: 0.3s;
}

.orders-card:hover {
    box-shadow: 0 20px 50px rgba(0,0,0,0.30);
}

.orders-card-body {
    padding: 30px;
    background: #ffffff;
}

/* ==============================
   ORDER ITEM
============================== */

.order-box {
    background: #ffffff;
    border: 1px solid #e5eaf2 !important;
    border-radius: 14px;
    padding: 25px;
    margin-bottom: 20px;
    transition: 0.3s;
    box-shadow: 0 5px 18px rgba(3,15,41,0.05);
}

.order-box:hover {
    border-color: #087cff !important;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(3,15,41,0.10);
}

/* ==============================
   ORDER INFORMATION
============================== */

.order-info-title {
    color: #8491a5;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
}

.order-info-value {
    color: #030f29;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 0;
    overflow-wrap: anywhere;
}

.order-number {
    color: #087cff;
    font-size: 18px;
    font-weight: 800;
}

.order-date {
    color: #8994a5 !important;
}

.order-divider {
    border-color: #e5eaf2;
    opacity: 1;
    margin: 22px 0;
}

/* ==============================
   ORDERED ITEMS
============================== */

.ordered-items-title {
    color: #030f29;
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 15px;
}

.ordered-product {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 13px 16px;
    margin-top: 9px;
    background: #f8faff;
    border: 1px solid #edf1f8;
    border-radius: 10px;
    transition: 0.2s;
}

.ordered-product:hover {
    background: #edf5ff;
    border-color: #087cff;
}

.product-name {
    color: #344054;
    font-size: 14px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.product-price {
    color: #000000;
    font-weight: 800;
    white-space: nowrap;
}

/* ==============================
   STATUS BADGES
============================== */

.order-status-badge {
    display: inline-block;
    padding: 7px 13px;
    border-radius: 20px;
    background: #e8f2ff;
    border: 1px solid #c8e0ff;
    color: #087cff;
    font-size: 12px;
    font-weight: 700;
}

.payment-status {
    color: #198754;
    font-weight: 700;
    font-size: 14px;
}

/* ==============================
   EMPTY ORDERS
============================== */

.empty-orders {
    text-align: center;
    padding: 60px 20px;
    color: #030f29;
}

.empty-orders i {
    color: #087cff;
    font-size: 55px;
    margin-bottom: 18px;
}

.empty-orders h5 {
    font-weight: 800;
}

.empty-orders p {
    color: #8994a5;
    font-size: 14px;
}

/* ==============================
   SHOP BUTTON
============================== */

.btn-shop-now {
    background: #030f29;
    color: #fff;
    border: 1px solid #030f29;
    padding: 11px 25px;
    border-radius: 8px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-shop-now:hover {
    background: #087cff;
    border-color: #087cff;
    color: #fff;
    transform: translateY(-2px);
}

/* ==============================
   PAGINATION
============================== */

.orders-card .pagination {
    margin-top: 25px;
    margin-bottom: 0;
    gap: 5px;
}

.orders-card .page-link {
    background: #ffffff;
    border: 1px solid #e0e6ef;
    color: #087cff;
    border-radius: 7px;
    font-weight: 600;
}

.orders-card .page-item.active .page-link {
    background: #087cff;
    border-color: #087cff;
    color: #ffffff;
}

.orders-card .page-item.disabled .page-link {
    background: #f1f3f5;
    color: #a0a8b5;
}

/* ==============================
   RESPONSIVE
============================== */

@media (max-width: 767px) {

    .orders-page {
        padding: 35px 12px;
    }

    .orders-title {
        font-size: 25px;
    }

    .orders-card-body {
        padding: 16px;
    }

    .order-box {
        padding: 18px;
    }

    .order-info {
        margin-bottom: 18px;
    }

    .ordered-product {
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .product-price {
        font-size: 13px;
    }

}

@media(max-width: 400px) {

    .order-info-value {
        font-size: 13px;
    }

    .order-status-badge {
        font-size: 11px;
        padding: 6px 9px;
    }

}

/* FOOTER */

.footer {
    margin-top: 0 !important;
}

</style>


{{-- ==============================
     MY ORDERS SECTION
============================== --}}

<div class="orders-page">

    <div class="container">

        {{-- PAGE TITLE --}}

        <h2 class="orders-title">

            <i class="bi bi-bag-check me-2"></i>

            My Orders

        </h2>


        {{-- MAIN CARD --}}

        <div class="orders-card">

            <div class="orders-card-body">

                @forelse($orders as $order)

                    {{-- ORDER BOX --}}

                    <div class="order-box">

                        {{-- ORDER INFORMATION --}}

                        <div class="row align-items-center">

                            {{-- ORDER NUMBER --}}

                            <div class="col-md-3 col-6 order-info">

                                <div class="order-info-title">
                                    Order Number
                                </div>

                                <div class="order-number">
                                    #{{ $order->id }}
                                </div>

                                <p class="order-date small mb-0 mt-1">

                                    <i class="bi bi-calendar3 me-1"></i>

                                    {{ $order->created_at
                                        ? $order->created_at->format('d M Y')
                                        : 'Date unavailable' }}

                                </p>

                            </div>


                            {{-- TOTAL PRICE --}}

                            <div class="col-md-3 col-6 order-info">

                                <div class="order-info-title">
                                    Total Price
                                </div>

                                <p class="order-info-value">

                                    {{ number_format((float)($order->total_price ?? $order->total ?? 0)) }}
                                    MMK

                                </p>

                            </div>


                            {{-- ORDER STATUS --}}

                            <div class="col-md-3 col-6 order-info">

                                <div class="order-info-title">
                                    Order Status
                                </div>

                                @php
                                    $status = $order->order_status ?? $order->status ?? 'Pending';

                                    $statusClass = match(strtolower($status)) {
                                        'completed' => 'bg-success text-white',
                                        'cancelled' => 'bg-danger text-white',
                                        'processing' => 'bg-info text-dark',
                                        default => 'bg-warning text-dark',
                                    };
                                @endphp

                                <span class="order-status-badge {{ $statusClass }}">
                                    {{ $status }}
                                </span>

                            </div>


                            {{-- PAYMENT STATUS --}}

                            <div class="col-md-3 col-6 order-info">

                                <div class="order-info-title">
                                    Payment Status
                                </div>

                                <p class="payment-status mb-0">

                                    {{ $order->payment_status ?? 'Pending' }}

                                </p>

                            </div>

                        </div>


                        <hr class="order-divider">


                        {{-- ORDERED ITEMS --}}

                        <h6 class="ordered-items-title">

                            <i class="bi bi-bicycle me-2 text-primary"></i>

                            Ordered Items

                        </h6>


                        @forelse($order->items as $orderItem)

                            <div class="ordered-product">

                                <span class="product-name">

                                    {{ $orderItem->item->name ?? 'Product' }}

                                    × {{ $orderItem->quantity }}

                                </span>

                                <span class="product-price">

                                    {{ number_format((float)($orderItem->subtotal ?? 0)) }}
                                    MMK

                                </span>

                            </div>

                        @empty

                            <p class="text-muted small mb-0">
                                No product details available.
                            </p>

                        @endforelse

                    </div>

                @empty

                    {{-- EMPTY ORDERS --}}

                    <div class="empty-orders">

                        <i class="bi bi-bag-x"></i>

                        <h5 class="mt-3">
                            No Orders Found
                        </h5>

                        <p>
                            You haven't placed any orders yet.
                        </p>

                        <a href="{{ route('shop') }}"
                           class="btn btn-shop-now mt-2">

                            <i class="bi bi-shop me-1"></i>

                            Shop Now

                        </a>

                    </div>

                @endforelse


                {{-- PAGINATION --}}

                @if($orders->hasPages())

                    <div class="d-flex justify-content-center">

                        {{ $orders->links() }}

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection
