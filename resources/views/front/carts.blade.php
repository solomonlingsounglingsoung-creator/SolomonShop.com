
@extends('layouts.front')

@section('title', 'My Shopping Cart')

@section('content')

<style>
 
    .cart-wrapper {
        max-width: 1150px;
        margin: auto;
    }

    /* MAIN CARD */
    .cart-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .12);
    }

    /* HEADER */
    .cart-header {
        background: #030f29;
        color: #fff;
        padding: 25px 30px;
    }

    .cart-header h3 {
        margin: 0;
        font-size: 23px;
        font-weight: 700;
    }

    .cart-header i {
        color: #087cff;
    }

    /* BODY */
    .cart-body {
        padding: 30px;
    }

    /* TABLE */
    .cart-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .cart-table thead th {
        background: #030f29;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        padding: 15px 12px;
        white-space: nowrap;
        border: none;
    }

    .cart-table thead th:first-child {
        border-radius: 7px 0 0 0;
    }

    .cart-table thead th:last-child {
        border-radius: 0 7px 0 0;
    }

    .cart-table tbody td {
        font-size: 13px;
        color: #333;
        padding: 14px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #e9ecef;
    }

    .cart-table tbody tr:hover {
        background: #f8faff;
    }

    .cart-image {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #dee2e6;
    }

    .quantity-btn {
        width: 29px;
        height: 29px;
        padding: 0;
        border: 1px solid #087cff;
        background: #fff;
        color: #087cff;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 700;
    }

    .quantity-btn:hover {
        background: #087cff;
        color: #fff;
    }

    .quantity-number {
        display: inline-block;
        min-width: 30px;
        text-align: center;
        font-weight: 700;
        color: #030f29;
    }

    .cart-total-row td {
        background: #f1f5fa;
        color: #030f29;
        font-size: 16px;
        font-weight: 800;
        padding: 18px 12px;
    }

    .empty-cart {
        padding: 45px 15px !important;
        text-align: center;
        color: #777 !important;
    }

    .empty-cart i {
        font-size: 45px;
        color: #030f29;
        margin-bottom: 15px;
    }

    /* PAYMENT SECTION */
    .payment-section {
        margin-top: 35px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
    }

    .payment-header {
        background: #030f29;
        color: #fff;
        padding: 20px 25px;
    }

    .payment-header h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
    }

    .payment-header i {
        color: #087cff;
    }

    .payment-body {
        padding: 25px;
    }

    .payment-body .form-label {
        color: #030f29;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .payment-body .form-control,
    .payment-body .form-select {
        background: #f8f9fa;
        color: #212529;
        border: 1px solid #ced4da;
        border-radius: 8px;
        padding: 11px 13px;
        font-size: 14px;
    }

    .payment-body .form-control:focus,
    .payment-body .form-select:focus {
        background: #fff;
        border-color: #087cff;
        box-shadow: 0 0 0 3px rgba(8, 124, 255, .12);
    }

    .payment-help {
        color: #6c757d;
        font-size: 12px;
    }

    /* ORDER BUTTON */
    .btn-order {
        background: #087cff;
        color: #fff;
        border: 1px solid #087cff;
        border-radius: 8px;
        padding: 13px 20px;
        font-size: 15px;
        font-weight: 700;
        transition: .25s;
    }

    .btn-order:hover {
        background: #030f29;
        border-color: #030f29;
        color: #fff;
    }

    .btn-order:disabled {
        background: #6c757d;
        border-color: #6c757d;
        cursor: not-allowed;
    }

    .btn-login {
        background: #087cff;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 13px;
        font-weight: 700;
        text-decoration: none;
        display: block;
        text-align: center;
    }

    .btn-login:hover {
        background: #030f29;
        color: #fff;
    }

    /* ALERT */
    .cart-card .alert {
        border-radius: 9px;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .cart-page {
            padding: 35px 10px;
        }

        .cart-body {
            padding: 18px;
        }

        .cart-header {
            padding: 20px;
        }

        .cart-header h3 {
            font-size: 20px;
        }

        .payment-body {
            padding: 18px;
        }

        .cart-table thead th,
        .cart-table tbody td {
            padding: 11px 9px;
        }
    }
</style>
<br><br>
<div class="cart-page">

    <div class="cart-wrapper">

        <div class="cart-card">

            {{-- HEADER --}}
            <div class="cart-header">

                <h3>
                    <i class="fas fa-shopping-cart me-2"></i>
                    My Shopping Cart
                </h3>

                <small class="text-white-50">
                    Review your products and complete your order.
                </small>

            </div>

            {{-- BODY --}}
            <div class="cart-body">

                {{-- SUCCESS MESSAGE --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                        </button>
                    </div>
                @endif

                {{-- ERROR MESSAGE --}}
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                        </button>
                    </div>
                @endif

                {{-- VALIDATION ERRORS --}}
                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please fix the following errors:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- CART TABLE --}}
                <div class="table-responsive">

                    <table class="table cart-table align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Item Name</th>
                                <th>Item Image</th>
                                <th>Item Price</th>
                                <th>Discount</th>
                                <th>Qty</th>
                                <th>Amount</th>
                            </tr>
                        </thead>

                        <tbody id="cart-body">
                            <tr>
                                <td colspan="7" class="text-center">
                                    Loading cart...
                                </td>
                            </tr>
                        </tbody>

                        <tfoot>
                            <tr class="cart-total-row">
                                <td colspan="6" class="text-end">
                                    Total
                                </td>

                                <td id="cart-total">
                                    0 MMK
                                </td>
                            </tr>
                        </tfoot>

                    </table>

                </div>

                {{-- PAYMENT FORM --}}
                <div class="payment-section">

                    <div class="payment-header">
                        <h5>
                            <i class="fas fa-credit-card me-2"></i>
                            Checkout & Payment Information
                        </h5>
                    </div>

                    <div class="payment-body">

                        @guest

                            <a href="{{ route('login') }}"
                               class="btn-login">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Login to Order
                            </a>

                        @else

                            <form action="{{ route('orderNow') }}"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  id="paymentForm">

                                @csrf

                                {{-- CART DATA --}}
                                <input type="hidden"
                                       name="cart_data"
                                       id="cart-data">

                                <div class="row">

                                    {{-- CUSTOMER NAME --}}
                                    <div class="col-md-6 mb-3">

                                        <label class="form-label">
                                            <i class="bi bi-person me-2"></i>
                                            Customer Name
                                        </label>

                                        <input type="text"
                                               class="form-control"
                                               name="customer_name"
                                               value="{{ auth()->user()->name }}"
                                               readonly
                                               required>

                                    </div>

                                    {{-- EMAIL --}}
                                    <div class="col-md-6 mb-3">

                                        <label class="form-label">
                                            <i class="bi bi-envelope me-2"></i>
                                            Email
                                        </label>

                                        <input type="email"
                                               class="form-control"
                                               name="customer_email"
                                               value="{{ auth()->user()->email }}"
                                               readonly>

                                    </div>

                                    {{-- PHONE --}}
                                    <div class="col-md-6 mb-3">

                                        <label class="form-label">
                                            <i class="bi bi-telephone me-2"></i>
                                            Phone Number
                                        </label>

                                        <input type="text"
                                               class="form-control"
                                               name="phone"
                                               value="{{ old('phone') }}"
                                               placeholder="Enter phone number"
                                               maxlength="30"
                                               required>

                                    </div>

                                    {{-- PAYMENT METHOD --}}
                                    <div class="col-md-6 mb-3">

                                        <label class="form-label">
                                            <i class="bi bi-wallet2 me-2"></i>
                                            Payment Method
                                        </label>

                                        <select class="form-select"
                                                name="payment_method"
                                                required>

                                            <option value="">
                                                Choose Payment Method
                                            </option>

                                            @foreach($payments as $payment)

                                                <option value="{{ $payment->id }}"
                                                    {{ old('payment_method') == $payment->id ? 'selected' : '' }}>

                                                    {{ $payment->name }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </div>

                                    {{-- ADDRESS --}}
                                    <div class="col-12 mb-3">

                                        <label class="form-label">
                                            <i class="bi bi-geo-alt me-2"></i>
                                            Customer Address
                                        </label>

                                        <textarea class="form-control"
                                                  name="address"
                                                  rows="3"
                                                  placeholder="Enter your delivery address"
                                                  required>{{ old('address') }}</textarea>

                                    </div>

                                    {{-- PAYMENT SLIP --}}
                                    <div class="col-12 mb-3">

                                        <label class="form-label">
                                            <i class="bi bi-image me-2"></i>
                                            Payment Slip
                                        </label>

                                        <input type="file"
                                               class="form-control"
                                               name="payment_slip"
                                               id="payment_slip"
                                               accept="image/jpeg,image/png,image/webp"
                                               required>

                                        <small class="payment-help d-block mt-2">
                                            Allowed: JPG, JPEG, PNG, WEBP.
                                            Maximum 5MB.
                                        </small>

                                    </div>

                                </div>

                                {{-- ORDER BUTTON --}}
                                <button type="submit"
                                        class="btn btn-order w-100"
                                        id="order-now">

                                    <i class="fas fa-shopping-cart me-2"></i>
                                    Order Now

                                </button>

                            </form>

                        @endguest

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection


{{-- JAVASCRIPT --}}
@section('scripts')

<script>
$(document).ready(function () {

    // GET CART ITEMS
    function getCartItems() {

        try {
            let items = JSON.parse(
                localStorage.getItem('shops') || '[]'
            );

            return Array.isArray(items) ? items : [];

        } catch (error) {
            console.error('Cart data error:', error);
            return [];
        }
    }

    // SAVE CART ITEMS
    function saveCartItems(items) {

        localStorage.setItem(
            'shops',
            JSON.stringify(items)
        );
    }

    // FORMAT PRICE
    function formatPrice(price) {
        return Number(price).toLocaleString('en-US');
    }

    // ESCAPE HTML
    function escapeHtml(value) {

        return $('<div>')
            .text(String(value ?? ''))
            .html();
    }

    // UPDATE CART COUNT
    function updateCount() {

        let items = getCartItems();

        let totalQty = items.reduce(function (total, item) {

            return total + Math.max(
                0,
                Number(item.qty) || 0
            );

        }, 0);

        $('#item-count').text(totalQty);
    }

    // DISPLAY CART
    function getData() {

        let items = getCartItems();

        let data = '';
        let total = 0;

        // EMPTY CART
        if (items.length === 0) {

            data = `
                <tr>
                    <td colspan="7" class="empty-cart">

                        <i class="fas fa-shopping-bag d-block"></i>

                        <h5>Your Shopping Cart is Empty</h5>

                        <p class="mb-2">
                            Add some products to your cart.
                        </p>

                        <a href="{{ route('shop') }}"
                           class="btn btn-primary mt-2">
                            Continue Shopping
                        </a>

                    </td>
                </tr>
            `;

            $('#cart-body').html(data);
            $('#cart-total').text('0 MMK');
            $('#order-now').prop('disabled', true);

            updateCount();

            return;
        }

        // DISPLAY PRODUCTS
        $.each(items, function (i, item) {

            let price = Number(item.price) || 0;

            let discount = Math.min(
                100,
                Math.max(0, Number(item.discount) || 0)
            );

            let qty = Math.min(
                99,
                Math.max(1, Number(item.qty) || 1)
            );

            let finalPrice = price - (
                price * discount / 100
            );

            let amount = Math.round(finalPrice * qty);

            total += amount;

            let image = escapeHtml(item.image || '');
            let name = escapeHtml(item.name || 'Product');

            data += `
                <tr>

                    <td>${i + 1}</td>

                    <td class="fw-bold">
                        ${name}
                    </td>

                    <td>
                        <img src="${image}"
                             class="cart-image"
                             alt="Product">
                    </td>

                    <td>
                        ${formatPrice(price)} MMK
                    </td>

                    <td>
                        ${discount}%
                    </td>

                    <td class="text-nowrap">

                        <button type="button"
                                class="quantity-btn minus"
                                data-key="${i}">
                            -
                        </button>

                        <span class="quantity-number">
                            ${qty}
                        </span>

                        <button type="button"
                                class="quantity-btn plus"
                                data-key="${i}">
                            +
                        </button>

                    </td>

                    <td class="fw-bold">
                        ${formatPrice(amount)} MMK
                    </td>

                </tr>
            `;
        });

        $('#cart-body').html(data);

        $('#cart-total').text(
            formatPrice(total) + ' MMK'
        );

        $('#order-now').prop('disabled', false);

        updateCount();
    }

    // DECREASE QUANTITY
    $('#cart-body').on('click', '.minus', function () {

        let key = Number($(this).data('key'));
        let items = getCartItems();

        if (!items[key]) return;

        let qty = Number(items[key].qty) || 1;

        if (qty <= 1) {

            let answer = confirm(
                'Remove this item from your cart?'
            );

            if (answer) {
                items.splice(key, 1);
            }

        } else {
            items[key].qty = qty - 1;
        }

        saveCartItems(items);
        getData();
    });

    // INCREASE QUANTITY
    $('#cart-body').on('click', '.plus', function () {

        let key = Number($(this).data('key'));
        let items = getCartItems();

        if (!items[key]) return;

        let qty = Number(items[key].qty) || 1;

        if (qty >= 99) return;

        items[key].qty = qty + 1;

        saveCartItems(items);
        getData();
    });

    // ORDER SUBMIT
    let submitting = false;

    $('#paymentForm').on('submit', function (e) {

        let items = getCartItems();

        if (items.length === 0) {

            e.preventDefault();
            alert('Your shopping cart is empty!');

            return;
        }

        // VALIDATE CART ITEMS
        let validItems = items.filter(function (item) {

            return Number.isInteger(Number(item.id))
                && Number(item.id) > 0
                && Number.isInteger(Number(item.qty))
                && Number(item.qty) > 0
                && Number(item.qty) <= 99;

        });

        if (validItems.length !== items.length) {

            e.preventDefault();
            alert('Some cart items are invalid. Please check your cart.');

            return;
        }

        // SEND CART DATA TO LARAVEL
        $('#cart-data').val(
            JSON.stringify(validItems)
        );

        // PREVENT DUPLICATE SUBMIT
        if (submitting) {

            e.preventDefault();
            return;
        }

        submitting = true;

        $('#order-now')
            .prop('disabled', true)
            .html('Processing...');

    });

    // CLEAR CART AFTER SUCCESSFUL ORDER
    @if(session('success'))
        localStorage.removeItem('shops');
        $('#item-count').text('0');
    @endif

    // INITIAL DISPLAY
    getData();

});
</script>

@endsection
