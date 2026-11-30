
@extends('layouts.front')

@section('title', 'Edit Profile')

@section('content')

<style>
 

    .edit-profile-wrapper {
        max-width: 850px;
        margin: auto;
    }

    .edit-title {
        color: #000;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .edit-subtitle {
        color: #000000;
        font-size: 14px;
    }

    /* CARD */
    .edit-profile-card {
        background: #fff;
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    /* HEADER */
    .edit-profile-header {
        background: #030f29;
        color: #fff;
        padding: 25px 30px;
    }

    .edit-profile-header h4 {
        font-size: 21px;
        font-weight: 700;
        margin: 0;
    }

    .edit-profile-header i {
        color: #087cff;
    }

    /* BODY */
    .edit-profile-body {
        background: #fff;
        padding: 35px;
    }

    /* PROFILE IMAGE */
    .edit-profile-image {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border: 4px solid #087cff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
    }

    .edit-profile-avatar {
        width: 120px;
        height: 120px;
        background: #030f29;
        color: #fff;
        font-size: 40px;
        font-weight: 800;
        border: 4px solid #087cff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
    }

    /* LABEL */
    .edit-profile-card .form-label {
        color: #030f29;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    /* INPUT */
    .edit-profile-card .form-control {
        background: #f8f9fa !important;
        color: #212529 !important;
        border: 1px solid #ced4da !important;
        border-radius: 9px;
        padding: 12px 14px;
        font-size: 14px;
        transition: all .25s ease;
    }

    .edit-profile-card .form-control:focus {
        background: #fff !important;
        border-color: #087cff !important;
        box-shadow: 0 0 0 3px rgba(8, 124, 255, .12) !important;
    }

    .edit-profile-card .form-control::placeholder {
        color: #9299a1 !important;
    }

    .edit-profile-card input[type="file"] {
        padding: 10px;
    }

    .edit-profile-card input[type="file"]::file-selector-button {
        background: #087cff;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 7px 12px;
        margin-right: 12px;
        cursor: pointer;
    }

    /* HELP TEXT */
    .edit-profile-help {
        color: #6c757d;
        font-size: 12px;
    }

    /* DIVIDER */
    .edit-profile-card hr {
        border-color: #dee2e6;
        opacity: 1;
        margin: 28px 0;
    }

    /* BUTTONS */
    .btn-save-profile {
        background: #087cff;
        color: #fff;
        border: 1px solid #087cff;
        border-radius: 8px;
        padding: 11px 23px;
        font-weight: 700;
        transition: .25s;
    }

    .btn-save-profile:hover {
        background: #030f29;
        color: #fff;
        border-color: #030f29;
        transform: translateY(-2px);
    }

    .btn-cancel-profile {
        background: #030f29;
        color: #fff;
        border: 1px solid #030f29;
        border-radius: 8px;
        padding: 11px 23px;
        font-weight: 700;
        transition: .25s;
        text-decoration: none;
    }

    .btn-cancel-profile:hover {
        background: #087cff;
        color: #fff;
        border-color: #087cff;
    }

    /* ALERT */
    .edit-profile-card .alert {
        border-radius: 10px;
    }

    /* RESPONSIVE */
    @media (max-width: 576px) {
        .edit-profile-page {
            padding: 35px 10px;
        }

        .edit-title {
            font-size: 25px;
        }

        .edit-profile-body {
            padding: 22px 17px;
        }

        .edit-profile-header {
            padding: 20px;
        }

        .edit-profile-header h4 {
            font-size: 18px;
        }

        .btn-save-profile,
        .btn-cancel-profile {
            width: 100%;
            text-align: center;
        }
    }
</style>
<br>
<div class="edit-profile-page">

    <div class="edit-profile-wrapper">

        {{-- PAGE TITLE --}}
        <div class="text-center mb-4">

            <h2 class="edit-title mb-2">
                Edit My Profile
            </h2>

            <p class="edit-subtitle mb-0">
                Update your personal information and profile photo.
            </p>

        </div>

        <div class="edit-profile-card">

            {{-- HEADER --}}
            <div class="edit-profile-header">

                <h4>
                    <i class="bi bi-person-gear me-2"></i>
                    Account Information
                </h4>

            </div>

            {{-- BODY --}}
            <div class="edit-profile-body">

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

                {{-- PROFILE FORM --}}
                <form action="{{ route('profile.update') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- PROFILE IMAGE --}}
                    <div class="text-center mb-4">

                        @if($user->profile && file_exists(public_path(ltrim($user->profile, '/'))))

                            <img
                                src="{{ asset($user->profile) }}"
                                class="rounded-circle edit-profile-image mb-3"
                                alt="Profile Image">

                        @else

                            <div class="rounded-circle edit-profile-avatar mx-auto mb-3 d-flex align-items-center justify-content-center">

                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}

                            </div>

                        @endif

                        <div class="mx-auto" style="max-width: 400px;">

                            <label class="form-label d-block">

                                <i class="bi bi-camera me-2"></i>
                                Profile Photo

                            </label>

                            <input type="file"
                                   name="profile"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp">

                            <small class="edit-profile-help d-block mt-2">
                                Allowed formats: JPG, JPEG, PNG, WEBP.
                                Maximum size: 2MB.
                            </small>

                        </div>

                    </div>

                    <hr>

                    {{-- FULL NAME --}}
                    <div class="mb-4">

                        <label class="form-label">
                            <i class="bi bi-person me-2"></i>
                            Full Name
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $user->name) }}"
                               placeholder="Enter your full name"
                               required>

                    </div>

                    {{-- EMAIL --}}
                    <div class="mb-4">

                        <label class="form-label">
                            <i class="bi bi-envelope me-2"></i>
                            Email Address
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $user->email) }}"
                               placeholder="Enter your email"
                               required>

                    </div>

                    {{-- PHONE --}}
                    <div class="mb-4">

                        <label class="form-label">
                            <i class="bi bi-telephone me-2"></i>
                            Phone Number
                        </label>

                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="Enter your phone number">

                    </div>

                    {{-- ADDRESS --}}
                    <div class="mb-4" id="address">

                        <label class="form-label">
                            <i class="bi bi-geo-alt me-2"></i>
                            Address
                        </label>

                        <textarea name="address"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Enter your address">{{ old('address', $user->address) }}</textarea>

                    </div>

                    {{-- BUTTONS --}}
                    <div class="d-flex flex-wrap gap-3">

                        <button type="submit"
                                class="btn btn-save-profile">

                            <i class="bi bi-save me-2"></i>
                            Save Changes

                        </button>

                        <a href="{{ route('profile.index') }}"
                           class="btn btn-cancel-profile">

                            <i class="bi bi-arrow-left me-2"></i>
                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
