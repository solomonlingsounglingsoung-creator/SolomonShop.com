
@extends('layouts.admin')

@section('content')

<style>
    .payment-create-wrapper {
        min-height: 100vh;
        padding: 30px 20px;
        background: linear-gradient(135deg, #5e6060, #bfbaba, #141414);
    }

    .payment-page-title {
        color: #fff;
        font-size: 30px;
        font-weight: 700;
    }

    .payment-page-subtitle {
        color: #e8e8e8;
    }

    .payment-breadcrumb {
        background: rgba(255, 255, 255, .15);
        padding: 12px 18px;
        border-radius: 8px;
    }

    .payment-breadcrumb a {
        color: #fff;
        text-decoration: none;
    }

    .payment-breadcrumb .active {
        color: #ddd;
    }

    .payment-form-card {
        background: #fff;
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .2);
        max-width: 850px;
        margin: auto;
    }

    .payment-form-header {
        background: #030f29;
        color: #fff;
        padding: 20px 25px;
        font-size: 19px;
        font-weight: 600;
    }

    .payment-form-body {
        padding: 30px;
    }

    .payment-form-label {
        color: #030f29;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .payment-form-control {
        border: 1px solid #ced4da;
        border-radius: 8px;
        padding: 12px 14px;
        transition: .3s;
    }

    .payment-form-control:focus {
        border-color: #087cff;
        box-shadow: 0 0 0 3px rgba(8, 124, 255, .12);
    }

    .logo-upload-box {
        background: #f8faff;
        border: 2px dashed #aabbd1;
        border-radius: 12px;
        padding: 25px;
        text-align: center;
    }

    .logo-upload-icon {
        color: #087cff;
        font-size: 35px;
        margin-bottom: 12px;
    }

    .logo-preview {
        display: none;
        max-width: 220px;
        max-height: 160px;
        object-fit: contain;
        margin: 20px auto 0;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 10px;
        background: #fff;
    }

    .payment-submit-btn {
        background: #087cff;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 11px 25px;
        font-weight: 600;
        transition: .3s;
    }

    .payment-submit-btn:hover {
        background: #0056b3;
    }

    .payment-cancel-btn {
        border-radius: 8px;
        padding: 11px 25px;
        font-weight: 600;
    }

    @media (max-width: 576px) {
        .payment-create-wrapper {
            padding: 20px 10px;
        }

        .payment-page-title {
            font-size: 24px;
        }

        .payment-form-body {
            padding: 20px 15px;
        }

        .payment-form-header {
            padding: 16px;
        }
    }
</style>

<div class="payment-create-wrapper">

    <div class="container-fluid px-2">

        {{-- Page Heading --}}
        <div class="mb-4">
            <h1 class="payment-page-title mt-2">
                Create Payment
            </h1>

            <p class="payment-page-subtitle">
                Add a new payment method to your Bike Shop
            </p>
        </div>

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb payment-breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('backend.dashboard') }}">Dashboard</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('backend.payments.index') }}">Payments</a>
                </li>

                <li class="breadcrumb-item active">
                    Create Payment
                </li>
            </ol>
        </nav>

        {{-- Create Payment Form --}}
        <div class="payment-form-card">

            <div class="payment-form-header">
                <i class="fas fa-credit-card me-2"></i>
                Payment Information
            </div>

            <div class="payment-form-body">

                <form action="{{ route('backend.payments.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    {{-- Payment Name --}}
                    <div class="mb-4">

                        <label for="name" class="form-label payment-form-label">
                            Payment Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control payment-form-control @error('name') is-invalid @enderror"
                            placeholder="Enter payment name (e.g. KBZPay)"
                            value="{{ old('name') }}"
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Payment Logo --}}
                    <div class="mb-4">

                        <label for="logo" class="form-label payment-form-label">
                            Payment Logo
                        </label>

                        <div class="logo-upload-box">

                            <div class="logo-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>

                            <h6 class="fw-bold">Upload Payment Logo</h6>

                            <p class="text-muted small">
                                Choose a payment logo image from your computer.
                            </p>

                            <input
                                type="file"
                                id="logo"
                                name="logo"
                                accept="image/*"
                                class="form-control payment-form-control @error('logo') is-invalid @enderror"
                            >

                            @error('logo')
                                <div class="invalid-feedback text-start">
                                    {{ $message }}
                                </div>
                            @enderror

                            <img
                                id="logoPreview"
                                class="logo-preview"
                                src="#"
                                alt="Payment Logo Preview"
                            >

                        </div>

                        <small class="text-muted d-block mt-2">
                            Supported formats: JPG, JPEG, PNG, WEBP.
                        </small>

                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">

                        <button type="submit" class="payment-submit-btn">
                            <i class="fas fa-save me-2"></i>
                            Create Payment
                        </button>

                        <a href="{{ route('backend.payments.index') }}"
                           class="btn btn-secondary payment-cancel-btn">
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
document.addEventListener('DOMContentLoaded', function () {

    const logoInput = document.getElementById('logo');
    const logoPreview = document.getElementById('logoPreview');

    logoInput.addEventListener('change', function () {

        const file = this.files[0];

        if (file) {

            if (!file.type.startsWith('image/')) {
                alert('Please select an image file.');
                this.value = '';
                logoPreview.style.display = 'none';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                logoPreview.src = event.target.result;
                logoPreview.style.display = 'block';
            };

            reader.readAsDataURL(file);

        } else {

            logoPreview.src = '#';
            logoPreview.style.display = 'none';

        }

    });

});
</script>

@endsection
