
@extends('layouts.front')

@section('content')

<style>

/* =========================
   VIDEO SECTION
========================= */

.trek-video-section {
    position: relative;
    width: 100%;
    height: 500px;
    overflow: hidden;
    background: #111;
}

.trek-video-section video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* VIDEO OVERLAY */

.trek-video-section::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.35);
    pointer-events: none;
}

/* VIDEO TEXT */

.trek-video-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 2;
    width: 90%;
    text-align: center;
    color: white;
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
}

.trek-video-content h1 {
    font-size: 50px;
    font-weight: 900;
    letter-spacing: 3px;
    margin-bottom: 10px;
}

.trek-video-content p {
    font-size: 19px;
    margin-top: 10px;
}


/* =========================
   PRODUCTS GRID
========================= */

.products {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 25px;
    padding: 20px 0;
    align-items: stretch;
}


/* =========================
   PRODUCT CARD
========================= */

.product-card {
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    background: white;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
}


/* =========================
   PRODUCT IMAGE
========================= */

.product-card .product-image {
    width: 100%;
    height: 225px;
    object-fit: contain;
    display: block;
    padding: 15px;
    background: #111;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image {
    transform: scale(1.05);
}


/* =========================
   DISCOUNT BADGE
========================= */

.discount-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #ef4444;
    color: white;
    font-size: 12px;
    font-weight: bold;
    padding: 7px 12px;
    border-radius: 20px;
    z-index: 2;
}


/* =========================
   PRODUCT DETAILS
========================= */

.product-details {
    padding: 20px;
    background: white;
    text-align: center;
    flex-grow: 1;
}

.product-details h5 {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 12px;
    color: #222;
    min-height: 25px;
}


/* =========================
   PRICE
========================= */

.old-price {
    color: #888;
    text-decoration: line-through;
    font-size: 14px;
    margin-right: 5px;
}

.new-price {
    color: #e63946;
    font-size: 18px;
    font-weight: bold;
}

.normal-price {
    color: #087cff;
    font-size: 18px;
    font-weight: bold;
}


/* =========================
   PRODUCT BUTTONS
========================= */

.product-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding: 15px 20px 20px;
    background: white;
}

.details-btn,
.buy-btn {
    flex: 1;
    text-align: center;
    padding: 10px 8px;
    border-radius: 5px;
    font-size: 13px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
    border: none;
    transition: 0.3s ease;
    white-space: nowrap;
}

.details-btn {
    color: #222;
    border: 1px solid #222;
    background: white;
}

.details-btn:hover {
    background: #222;
    color: white;
}

.buy-btn {
    color: white;
    background: #087cff;
}

.buy-btn:hover {
    background: #005dcc;
    color: white;
}

.buy-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}


/* =========================
   PAGINATION
========================= */

.pagination {
    flex-wrap: wrap;
    gap: 4px;
}

.pagination .page-link {
    color: #222;
}

.pagination .active .page-link {
    background: #087cff;
    border-color: #087cff;
    color: white;
}


/* =========================
   TABLET
========================= */

@media (max-width: 991px) {

    .products {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .trek-video-section {
        height: 350px;
    }

    .trek-video-content h1 {
        font-size: 38px;
    }
}


/* =========================
   MOBILE
========================= */

@media (max-width: 576px) {

    .products {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .product-card .product-image {
        height: 260px;
        object-fit: contain;
    }

    .trek-video-section {
        height: 250px;
    }

    .trek-video-content h1 {
        font-size: 27px;
        letter-spacing: 1px;
    }

    .trek-video-content p {
        font-size: 14px;
    }

    .product-actions {
        padding: 15px;
    }
}

</style>


<!-- =========================
     TREK VIDEO SECTION
========================= -->

<section class="trek-video-section">

    <video
        id="trekVideo"
        autoplay
        muted
        playsinline
        preload="auto"
    >
        <source
            src="{{ asset('videos/trek-video-1.mp4') }}"
            type="video/mp4"
        >

        Your browser does not support HTML5 video.
    </video>

    <div class="trek-video-content">

        <h1>RIDE YOUR WAY</h1>

        <p>Discover Your Next Adventure</p>

    </div>

</section>


<!-- =========================
     VIDEO AUTO SWITCH SCRIPT
========================= -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const video = document.getElementById('trekVideo');

    const videos = [
        "{{ asset('videos/trek-video-1.mp4') }}",
        "{{ asset('videos/trek-video-2.mp4') }}"
    ];

    let currentVideo = 0;

    video.addEventListener('ended', function () {

        currentVideo = (currentVideo + 1) % videos.length;

        video.src = videos[currentVideo];

        video.load();

        video.play().catch(function(error) {
            console.error('Video playback error:', error);
        });

    });

    // Initial autoplay attempt

    video.play().catch(function(error) {
        console.log('Autoplay may be blocked:', error);
    });

});

</script>


<!-- =========================
     PRODUCTS SECTION
========================= -->

<section class="py-5">

    <div class="container px-4 px-lg-5">

        <div class="products">

            @forelse($items as $item)

                @php

                    $discount = min(100, max(0, (float) ($item->discount ?? 0)));

                    $price = (float) $item->price;

                    $finalPrice = $price - ($price * $discount / 100);

                @endphp


                <!-- PRODUCT CARD -->

                <div class="product-card">


                    <!-- DISCOUNT BADGE -->

                    @if($discount > 0)

                        <div class="discount-badge">

                            {{ $discount }}% OFF

                        </div>

                    @endif


                    <!-- PRODUCT IMAGE -->

                    <img
                        class="product-image"
                        src="{{ asset($item->image) }}"
                        alt="{{ $item->name }}"
                        loading="lazy"
                    >


                    <!-- PRODUCT DETAILS -->

                    <div class="product-details">

                        <h5>
                            {{ $item->name }}
                        </h5>


                        @if($discount > 0)

                            <div>

                                <span class="old-price">
                                    {{ number_format($price) }} MMK
                                </span>

                                <span class="new-price">
                                    {{ number_format($finalPrice) }} MMK
                                </span>

                            </div>

                        @else

                            <div class="normal-price">
                                {{ number_format($price) }} MMK
                            </div>

                        @endif

                    </div>


                    <!-- PRODUCT ACTIONS -->

                    <div class="product-actions">


                        <!-- DETAILS BUTTON -->

                        <a
                            class="details-btn"
                            href="{{ route('shop-item', $item->id) }}"
                        >
                            Details
                        </a>


                        <!-- ADD TO CART BUTTON -->

                        <button
                            type="button"
                            class="buy-btn addToCart"
                            data-id="{{ $item->id }}"
                            data-name="{{ $item->name }}"
                            data-price="{{ $price }}"
                            data-discount="{{ $discount }}"
                            data-final-price="{{ $finalPrice }}"
                            data-image="{{ asset($item->image) }}"
                        >
                            Add To Cart
                        </button>


                    </div>

                </div>


            @empty

                <div class="text-center py-5">

                    <h4>No Products Available</h4>

                    <p>Please check back later.</p>

                </div>

            @endforelse

        </div>


        <!-- =========================
             PAGINATION
        ========================= -->

        <div class="d-flex justify-content-center mt-4">

            {{ $items->links() }}

        </div>

    </div>

</section>

@endsection
