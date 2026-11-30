
@extends('layouts.front')

@section('content')

<style>
    /* ==============================
       BIKE SHOP PRODUCT DETAIL PAGE
    ============================== */

    .shop-page {
        background: linear-gradient(135deg, #5e6060, #bfbaba, #141414);
        min-height: 100vh;
        padding-bottom: 60px;
    }

    /* PRODUCT DETAIL */

    .product-section {
        padding: 65px 0;
    }

    .product-wrapper {
        background: rgba(255, 255, 255, 0.88);
        border-radius: 18px;
        padding: 35px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
        backdrop-filter: blur(10px);
    }

    /* PRODUCT IMAGE GALLERY */

    .product-image-box {
        background: linear-gradient(145deg, #d8d8d8, #eeeeee);
        border-radius: 15px;
        padding: 20px;
        overflow: hidden;
    }

    .product-main-image {
        width: 100%;
        height: 420px;
        object-fit: contain;
        transition: transform 0.4s ease;
    }

    .product-image-box:hover .product-main-image {
        transform: scale(1.04);
    }

    .product-thumbnail-container {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        justify-content: center;
        margin-top: 15px;
    }

    .product-thumbnail {
        width: 78px;
        height: 78px;
        object-fit: contain;
        padding: 5px;
        background: #fff;
        border: 2px solid #ddd;
        border-radius: 9px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .product-thumbnail:hover,
    .product-thumbnail.active {
        border-color: #087cff;
        transform: translateY(-3px);
    }

    .product-code {
        display: inline-block;
        background: #030f29;
        color: white;
        padding: 7px 15px;
        border-radius: 30px;
        font-size: 12px;
        letter-spacing: 1px;
        margin-bottom: 18px;
    }

    .product-name {
        color: #030f29;
        font-size: 35px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .product-price {
        margin-bottom: 20px;
    }

    .product-price .new-price {
        color: #ff3030;
        font-size: 27px;
        font-weight: 800;
    }

    .product-old-price {
        color: #888;
        text-decoration: line-through;
        font-size: 17px;
        margin-right: 8px;
    }

    .discount-label {
        display: inline-block;
        background: #dc3545;
        color: white;
        padding: 5px 10px;
        font-size: 12px;
        border-radius: 5px;
        margin-left: 8px;
    }

    .product-description {
        color: #555;
        font-size: 15px;
        line-height: 1.9;
        margin-bottom: 28px;
    }

    .quantity-input {
        width: 75px;
        height: 43px;
        border: 1px solid #bbb;
        border-radius: 7px;
    }

    .main-cart-btn {
        background: #030f29;
        color: white;
        border: 2px solid #030f29;
        border-radius: 7px;
        padding: 10px 25px;
        font-weight: 600;
        transition: 0.3s;
    }

    .main-cart-btn:hover {
        background: #087cff;
        border-color: #087cff;
        color: white;
        transform: translateY(-2px);
    }

    /* ==============================
       RELATED PRODUCTS
    ============================== */

    .related-section {
        padding: 30px 0 60px;
    }

    .related-heading {
        color: white;
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 30px;
        padding-left: 15px;
        border-left: 5px solid #087cff;
    }

    .related-card {
        height: 100%;
        position: relative;
        background: linear-gradient(145deg, #dedede, #f0f0f0);
        border: 1px solid rgba(255,255,255,0.35);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0,0,0,0.18);
        transition: all 0.35s ease;
    }

    .related-card:hover {
        transform: translateY(-9px);
        box-shadow: 0 14px 28px rgba(0,0,0,0.3);
    }

    .related-image-link {
        display: block;
        background: linear-gradient(145deg, #bfc3c5, #e4e4e4);
        overflow: hidden;
    }

    .related-image {
        width: 100%;
        height: 190px;
        object-fit: contain;
        padding: 12px;
        transition: transform 0.4s ease;
    }

    .related-card:hover .related-image {
        transform: scale(1.08);
    }

    .sale-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #030f29;
        color: white;
        font-size: 11px;
        font-weight: 700;
        padding: 6px 13px;
        border-radius: 20px;
        z-index: 2;
    }

    .related-card-body {
        text-align: center;
        padding: 20px 12px 12px;
    }

    .related-product-name {
        color: #030f29;
        font-size: 17px;
        font-weight: 800;
        min-height: 42px;
        margin-bottom: 10px;
    }

    .related-price {
        margin-top: 12px;
        text-align: center;
        min-height: 35px;
    }

    .related-price .new-price {
        color: #ff3030;
        font-size: 20px;
        font-weight: 800;
    }

    .related-price .old-price {
        color: #777;
        font-size: 14px;
        text-decoration: line-through;
        margin-right: 8px;
    }

    .related-action {
        text-align: center;
        padding: 5px 12px 22px;
    }

    .related-cart-btn {
        display: inline-block;
        background: #030f29;
        color: white;
        border: 1px solid #030f29;
        border-radius: 6px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 600;
        transition: 0.3s;
    }

    .related-cart-btn:hover {
        background: #087cff;
        border-color: #087cff;
        color: white;
    }

    .no-related {
        background: rgba(255,255,255,0.85);
        padding: 25px;
        border-radius: 10px;
        text-align: center;
        color: #555;
    }

    /* ==============================
       RESPONSIVE DESIGN
    ============================== */

    @media (max-width: 991px) {
        .product-main-image {
            height: 330px;
        }

        .product-name {
            font-size: 29px;
        }

        .product-wrapper {
            padding: 25px;
        }
    }

    @media (max-width: 576px) {
        .product-section {
            padding: 30px 0;
        }

        .product-wrapper {
            padding: 18px;
            border-radius: 12px;
        }

        .product-main-image {
            height: 260px;
        }

        .product-name {
            font-size: 25px;
        }

        .product-price .new-price {
            font-size: 23px;
        }

        .product-thumbnail {
            width: 65px;
            height: 65px;
        }

        .related-section {
            padding: 25px 0 40px;
        }

        .related-heading {
            font-size: 24px;
        }

        .related-image {
            height: 175px;
        }
    }
</style>


<div class="shop-page">

    <!-- ==============================
         PRODUCT DETAIL
    ============================== -->

    <section class="product-section">

        <div class="container px-3 px-lg-5">

            <div class="product-wrapper">

                <div class="row gx-5 align-items-center">

                    <!-- PRODUCT IMAGE GALLERY -->
                    <div class="col-md-6 mb-4 mb-md-0">

                        @php
                            $productImages = collect([
                                $item->image,
                                $item->image_2,
                                $item->image_3,
                                $item->image_4,
                            ])->filter()->values();
                        @endphp

                        <div class="product-image-box">

                            <!-- MAIN IMAGE -->
                            <img
                                id="mainProductImage"
                                class="product-main-image"
                                src="{{ $productImages->isNotEmpty() ? asset(ltrim($productImages->first(), '/')) : '' }}"
                                alt="{{ $item->name }}"
                            >

                        </div>

                        <!-- THUMBNAIL IMAGES -->
                        @if($productImages->count() > 1)

                            <div class="product-thumbnail-container">

                                @foreach($productImages as $index => $image)

                                    <img
                                        src="{{ asset(ltrim($image, '/')) }}"
                                        alt="{{ $item->name }} Image {{ $index + 1 }}"
                                        class="product-thumbnail {{ $index == 0 ? 'active' : '' }}"
                                        onclick="changeProductImage(this)"
                                    >

                                @endforeach

                            </div>

                        @endif

                    </div>


                    <!-- PRODUCT INFORMATION -->
                    <div class="col-md-6">

                        <span class="product-code">
                            PRODUCT CODE: {{ $item->code_no }}
                        </span>

                        <h1 class="product-name">
                            {{ $item->name }}
                        </h1>

                        <!-- PRODUCT PRICE -->
                        <div class="product-price">

                            @if($item->discount > 0)

                                <span class="product-old-price">
                                    {{ number_format($item->price) }} MMK
                                </span>

                                <span class="new-price">
                                    {{ number_format($item->price - ($item->price * $item->discount / 100)) }} MMK
                                </span>

                                <span class="discount-label">
                                    {{ $item->discount }}% OFF
                                </span>

                            @else

                                <span class="new-price">
                                    {{ number_format($item->price) }} MMK
                                </span>

                            @endif

                        </div>


                        <p class="product-description">
                            {{ $item->description }}
                        </p>


                        <!-- ADD TO CART -->
                        <div class="d-flex align-items-center gap-3 flex-wrap">

                            <input
                                class="form-control text-center quantity-input qty"
                                id="inputQuantity"
                                type="number"
                                min="1"
                                value="1"
                            >

                            <button
                                class="main-cart-btn addToCart"
                                data-id="{{ $item->id }}"
                                data-name="{{ $item->name }}"
                                data-price="{{ $item->price }}"
                                data-discount="{{ $item->discount }}"
                                data-image="{{ $item->image }}"
                            >
                                <i class="bi bi-cart-plus"></i>
                                Add to Cart
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ==============================
         RELATED PRODUCTS
    ============================== -->

    <section class="related-section">

        <div class="container px-3 px-lg-5">

            <h2 class="related-heading">
                Related Products
            </h2>

            <div class="row g-4">

                @forelse($relatedItems as $relatedItem)

                    <div class="col-6 col-md-4 col-lg-3">

                        <div class="related-card">

                            <!-- DISCOUNT BADGE -->
                            @if($relatedItem->discount > 0)

                                <span class="sale-badge">
                                    {{ $relatedItem->discount }}% OFF
                                </span>

                            @endif


                            <!-- PRODUCT IMAGE -->
                            <a
                                href="{{ route('shop-item', $relatedItem->id) }}"
                                class="related-image-link"
                            >

                                <img
                                    src="{{ asset(ltrim($relatedItem->image, '/')) }}"
                                    alt="{{ $relatedItem->name }}"
                                    class="related-image"
                                >

                            </a>


                            <!-- PRODUCT INFORMATION -->
                            <div class="related-card-body">

                                <h5 class="related-product-name">
                                    {{ $relatedItem->name }}
                                </h5>


                                <!-- RELATED PRODUCT PRICE -->
                                <div class="related-price">

                                    @if($relatedItem->discount > 0)

                                        <span class="old-price">
                                            {{ number_format($relatedItem->price) }} MMK
                                        </span>

                                        <br>

                                        <span class="new-price">
                                            {{ number_format($relatedItem->price - ($relatedItem->price * $relatedItem->discount / 100)) }} MMK
                                        </span>

                                    @else

                                        <span class="new-price">
                                            {{ number_format($relatedItem->price) }} MMK
                                        </span>

                                    @endif

                                </div>

                            </div>


                            <!-- RELATED PRODUCT ADD TO CART -->
                            <div class="related-action">

                                <button
                                    class="related-cart-btn addToCart"
                                    data-id="{{ $relatedItem->id }}"
                                    data-name="{{ $relatedItem->name }}"
                                    data-price="{{ $relatedItem->price }}"
                                    data-discount="{{ $relatedItem->discount }}"
                                    data-image="{{ $relatedItem->image }}"
                                >
                                    <i class="bi bi-cart-plus"></i>
                                    Add to Cart
                                </button>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="no-related">
                            No related products available.
                        </div>

                    </div>

                @endforelse

            </div>

        </div>

    </section>

</div>


<!-- ==============================
     PRODUCT GALLERY JAVASCRIPT
============================== -->

<script>
    function changeProductImage(thumbnail) {

        const mainImage = document.getElementById('mainProductImage');

        if (!mainImage) {
            return;
        }

        // Change main image
        mainImage.src = thumbnail.src;

        // Remove active class from all thumbnails
        document.querySelectorAll('.product-thumbnail').forEach(function(image) {
            image.classList.remove('active');
        });

        // Add active class to clicked thumbnail
        thumbnail.classList.add('active');
    }
</script>

@endsection
