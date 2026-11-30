
@extends('layouts.front')

@section('title', 'Change Password - Bike Shop')

@section('content')

<style>

/* ==============================
   PASSWORD PAGE
============================== */

.password-page {
    width: 100%;
    min-height: 75vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 55px 15px;
    box-sizing: border-box;

    background: linear-gradient(
        135deg,
        #5e6060,
        #bfbaba,
        #141414
    );
}

/* ==============================
   PASSWORD CARD
============================== */

.password-card {
    width: 100%;
    max-width: 650px;
    background: #ffffff;
    border: none;
    border-radius: 18px;
    overflow: hidden;

    box-shadow: 0 15px 40px rgba(0,0,0,0.25);
    transition: 0.3s;
}

.password-card:hover {
    box-shadow: 0 20px 50px rgba(0,0,0,0.35);
}

/* ==============================
   HEADER
============================== */

.password-header {
    padding: 35px 28px;
    color: #fff;
    background: #030f29;
    text-align: center;
}

.password-header h4 {
    margin: 0;
    font-size: 28px;
    font-weight: 800;
}

.password-header p {
    color: #cccccc;
    font-size: 14px;
    margin: 10px 0 0;
}

/* ==============================
   CARD BODY
============================== */

.password-body {
    padding: 35px;
    background: #ffffff;
}

/* ==============================
   LABELS
============================== */

.password-body .form-label {
    color: #222;
    font-weight: 600;
    margin-bottom: 9px;
}

/* ==============================
   INPUTS
============================== */

.password-body .form-control {
    background: #ffffff;
    border: 1px solid #ddd;
    color: #222;
    border-radius: 8px;
    min-height: 48px;
    padding: 10px 15px;
    font-size: 14px;
    transition: 0.3s;
}

.password-body .form-control:focus {
    background: #ffffff;
    color: #222;
    border-color: #087cff;
    box-shadow: 0 0 0 3px rgba(8,124,255,0.12);
}

.password-body .form-control::placeholder {
    color: #999;
}

/* ==============================
   BUTTONS
============================== */

.btn-password-save {
    background: #030f29;
    color: #fff;
    border: 1px solid #030f29;
    border-radius: 8px;
    padding: 11px 22px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-password-save:hover {
    background: #087cff;
    border-color: #087cff;
    color: #fff;
    transform: translateY(-2px);
}

.btn-password-cancel {
    background: #f1f3f5;
    color: #344054;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 11px 22px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-password-cancel:hover {
    background: #e2e6ea;
    color: #030f29;
}

/* ==============================
   ALERT
============================== */

.password-body .alert-danger {
    border-radius: 10px;
    font-size: 14px;
}

.password-body .alert-success {
    border-radius: 10px;
}

/* ==============================
   RESPONSIVE
============================== */

@media(max-width: 576px) {

    .password-page {
        min-height: 70vh;
        padding: 35px 15px;
    }

    .password-card {
        border-radius: 14px;
    }

    .password-header {
        padding: 28px 18px;
    }

    .password-header h4 {
        font-size: 24px;
    }

    .password-body {
        padding: 25px 20px;
    }

    .password-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .password-actions .btn {
        width: 100%;
    }
}

/* FOOTER */

.footer {
    margin-top: 0 !important;
}

</style>


{{-- PASSWORD SECTION --}}

<div class="password-page">

    <div class="password-card">

        {{-- HEADER --}}

        <div class="password-header">

            <h4>
                <i class="bi bi-shield-lock me-2"></i>
                Change Password
            </h4>

            <p>
                Keep your Bike Shop account secure.
            </p>

        </div>


        {{-- BODY --}}

        <div class="password-body">

            {{-- SUCCESS MESSAGE --}}

            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show">

                    <i class="bi bi-check-circle me-2"></i>

                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>

            @endif


            {{-- ERROR MESSAGE --}}

            @if($errors->any())

                <div class="alert alert-danger">

                    <strong>
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Please check the following errors:
                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- PASSWORD FORM --}}

            <form action="{{ route('profile.password.update') }}"
                  method="POST">

                @csrf
                @method('PUT')


                {{-- CURRENT PASSWORD --}}

                <div class="mb-4">

                    <label class="form-label">
                        <i class="bi bi-lock me-1"></i>
                        Current Password
                    </label>

                    <input
                        type="password"
                        name="current_password"
                        class="form-control"
                        placeholder="Enter current password"
                        required
                        autocomplete="current-password"
                    >

                </div>


                {{-- NEW PASSWORD --}}

                <div class="mb-4">

                    <label class="form-label">
                        <i class="bi bi-key me-1"></i>
                        New Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter new password"
                        required
                        autocomplete="new-password"
                    >

                </div>


                {{-- CONFIRM PASSWORD --}}

                <div class="mb-4">

                    <label class="form-label">
                        <i class="bi bi-shield-check me-1"></i>
                        Confirm New Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Confirm new password"
                        required
                        autocomplete="new-password"
                    >

                </div>


                {{-- BUTTONS --}}

                <div class="password-actions d-flex gap-2">

                    <button type="submit"
                            class="btn btn-password-save">

                        <i class="bi bi-check-circle me-1"></i>

                        Update Password

                    </button>


                    <a href="{{ route('profile.index') }}"
                       class="btn btn-password-cancel">

                        <i class="bi bi-x-circle me-1"></i>

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
