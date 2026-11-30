
@extends('layouts.admin')

@section('content')

<style>

/* =========================
   PAGE BACKGROUND
========================= */

html, body {
    min-height: 100%;
}

#layoutSidenav,
#layoutSidenav_content,
#layoutSidenav_content main {
    background: transparent !important;
}

.payment-edit-wrapper {
    min-height: 100vh;
    padding: 30px 20px;
    background: linear-gradient(135deg, #5e6060, #bfbaba, #141414);
}


/* =========================
   PAGE HEADING
========================= */

.payment-page-title {
    color: white;
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 5px;
}

.payment-page-subtitle {
    color: #eeeeee;
    font-size: 14px;
    margin-bottom: 25px;
}


/* =========================
   FORM CARD
========================= */

.payment-edit-card {
    max-width: 850px;
    margin: 0 auto;
    border: none;
    border-radius: 12px;
    overflow: hidden;
    background: white;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.payment-edit-card .card-header {
    background: #030f29;
    color: white;
    padding: 20px 25px;
    border: none;
}

.payment-edit-card .card-header h4 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
}

.payment-edit-card .card-body {
    padding: 30px;
}


/* =========================
   FORM INPUT
========================= */

.payment-edit-card .form-label {
    font-weight: 600;
    color: #222;
    margin-bottom: 9px;
}

.payment-edit-card .form-control {
    padding: 12px 14px;
    border-radius: 7px;
    border: 1px solid #ced4da;
    font-size: 14px;
}

.payment-edit-card .form-control:focus {
    border-color: #087cff;
    box-shadow: 0 0 0 0.2rem rgba(8,124,255,0.15);
}


/* =========================
   IMAGE TABS
========================= */

.payment-image-tabs {
    border-bottom: 2px solid #dee2e6;
}

.payment-image-tabs .nav-link {
    color: #555;
    font-weight: 600;
    padding: 12px 18px;
    border-radius: 7px 7px 0 0;
}

.payment-image-tabs .nav-link:hover {
    color: #087cff;
}

.payment-image-tabs .nav-link.active {
    color: #087cff;
    background: white;
    border-color: #dee2e6 #dee2e6 white;
}


/* =========================
   IMAGE PREVIEW
========================= */

.payment-image-preview {
    width: 100%;
    max-width: 350px;
    height: 230px;
    object-fit: contain;
    display: block;
    margin: 10px auto;
    padding: 10px;
    border: 1px solid #dee2e6;
    border-radius: 10px;
    background: #f8f9fa;
}


/* =========================
   IMAGE UPLOAD AREA
========================= */

.payment-upload-box {
    padding: 25px;
    background: #f8f9fa;
    border: 2px dashed #b8c4d1;
    border-radius: 10px;
    text-align: center;
}

.payment-upload-box p {
    color: #666;
    font-size: 13px;
    margin-top: 10px;
}


/* =========================
   BUTTONS
========================= */

.payment-update-btn {
    background: #087cff;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 7px;
    font-weight: 600;
    transition: 0.3s;
}

.payment-update-btn:hover {
    background: #005dcc;
    color: white;
    transform: translateY(-2px);
}

.payment-cancel-btn {
    background: #6c757d;
    color: white;
    padding: 12px 25px;
    border-radius: 7px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.payment-cancel-btn:hover {
    background: #565e64;
    color: white;
}


/* =========================
   RESPONSIVE
========================= */

@media (max-width: 576px) {

    .payment-edit-wrapper {
        padding: 20px 10px;
    }

    .payment-page-title {
        font-size: 25px;
    }

    .payment-edit-card .card-body {
        padding: 18px;
    }

    .payment-image-preview {
        height: 180px;
    }

    .payment-image-tabs .nav-link {
        padding: 10px;
        font-size: 13px;
    }

    .payment-update-btn,
    .payment-cancel-btn {
        width: 100%;
        text-align: center;
    }

}

</style>


<div class="payment-edit-wrapper">

    <div class="container-fluid px-2">

        <!-- PAGE TITLE -->

        <div class="payment-page-title">
            Edit Payment
        </div>

        <p class="payment-page-subtitle">
            Update your bike shop payment information
        </p>


        <!-- EDIT PAYMENT CARD -->

        <div class="card payment-edit-card">

            <div class="card-header">

                <h4>
                    <i class="fas fa-edit me-2"></i>
                    Update Payment
                </h4>

            </div>


            <div class="card-body">

                <form
                    action="{{ route('backend.payments.update', $payment->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf
                    @method('PUT')


                    <!-- PAYMENT NAME -->

                    <div class="mb-4">

                        <label class="form-label">
                            Payment Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Enter payment name"
                            value="{{ old('name', $payment->name) }}"
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <!-- PAYMENT LOGO -->

                    <div class="mb-4">

                        <label class="form-label">
                            Payment Logo
                        </label>


                        <ul class="nav nav-tabs payment-image-tabs"
                            id="paymentImageTab"
                            role="tablist">

                            <li class="nav-item" role="presentation">

                                <button
                                    class="nav-link active"
                                    id="current-image-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#current-image"
                                    type="button"
                                    role="tab"
                                >
                                    <i class="fas fa-image me-1"></i>
                                    Current Image
                                </button>

                            </li>


                            <li class="nav-item" role="presentation">

                                <button
                                    class="nav-link"
                                    id="new-image-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#new-image"
                                    type="button"
                                    role="tab"
                                >
                                    <i class="fas fa-upload me-1"></i>
                                    Upload New Image
                                </button>

                            </li>

                        </ul>


                        <div class="tab-content border border-top-0 p-3">


                            <!-- CURRENT IMAGE -->

                            <div
                                class="tab-pane fade show active"
                                id="current-image"
                                role="tabpanel"
                            >

                                @if($payment->logo)

                                    <img
                                        src="{{ asset($payment->logo) }}"
                                        class="payment-image-preview"
                                        alt="Current Payment Logo"
                                    >

                                @else

                                    <div class="text-center py-4">

                                        <i class="fas fa-image fa-3x text-muted"></i>

                                        <p class="mt-2 mb-0">
                                            No current image available
                                        </p>

                                    </div>

                                @endif


                                <input
                                    type="hidden"
                                    name="old_image"
                                    value="{{ $payment->logo }}"
                                >

                            </div>


                            <!-- NEW IMAGE -->

                            <div
                                class="tab-pane fade"
                                id="new-image"
                                role="tabpanel"
                            >

                                <div class="payment-upload-box">

                                    <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>

                                    <input
                                        type="file"
                                        name="logo"
                                        id="paymentLogo"
                                        accept="image/*"
                                        class="form-control @error('logo') is-invalid @enderror"
                                    >

                                    @error('logo')
                                        <div class="text-danger small mt-2">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <p>
                                        Choose a new payment logo to replace the current one.
                                        Supported formats: JPG, PNG, JPEG.
                                    </p>


                                    <!-- NEW IMAGE PREVIEW -->

                                    <img
                                        id="logoPreview"
                                        class="payment-image-preview d-none"
                                        alt="New Payment Logo Preview"
                                    >

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- FORM BUTTONS -->

                    <div class="d-flex justify-content-center flex-wrap gap-3 mt-4">

                        <button
                            type="submit"
                            class="payment-update-btn"
                        >
                            <i class="fas fa-save me-2"></i>
                            Update Payment
                        </button>


                        <a
                            href="{{ route('backend.payments.index') }}"
                            class="payment-cancel-btn"
                        >
                            <i class="fas fa-times me-2"></i>
                            Cancel
                        </a>

                    </div>


                </form>

            </div>

        </div>

    </div>

</div>


@endsection


@section('script')

<script>

$(document).ready(function () {

    // Preview selected payment logo

    $('#paymentLogo').on('change', function (event) {

        const file = event.target.files[0];

        if (file) {

            const reader = new FileReader();

            reader.onload = function (e) {

                $('#logoPreview')
                    .attr('src', e.target.result)
                    .removeClass('d-none');

            };

            reader.readAsDataURL(file);

        } else {

            $('#logoPreview')
                .attr('src', '')
                .addClass('d-none');

        }

    });

});

</script>

@endsection
