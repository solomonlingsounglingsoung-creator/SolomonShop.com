
@extends('layouts.front')

@section('title', 'Register - Bike Shop')

@section('content')

<style>

/* REGISTER SECTION */

.register-section {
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

/* REGISTER CARD */

.register-card {
    width: 100%;
    max-width: 650px;
    background: #ffffff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,0.25);
    transition: 0.3s;
}

.register-card:hover {
    box-shadow: 0 20px 50px rgba(0,0,0,0.35);
}

/* HEADER */

.register-header {
    background: #030f29;
    color: white;
    text-align: center;
    padding: 35px 20px;
}

.register-header h2 {
    font-size: 30px;
    font-weight: 800;
    margin-bottom: 10px;
}

.register-header p {
    color: #cccccc;
    margin: 0;
    font-size: 14px;
}

/* CARD BODY */

.register-body {
    padding: 35px;
}

.register-body .form-label {
    font-weight: 600;
    color: #222;
    margin-bottom: 8px;
}

/* INPUT */

.register-body .form-control {
    min-height: 48px;
    border-radius: 8px;
    border: 1px solid #ddd;
    padding: 10px 15px;
    font-size: 14px;
    transition: 0.3s;
}

.register-body textarea.form-control {
    min-height: 100px;
    resize: vertical;
}

.register-body input[type="file"].form-control {
    padding: 10px;
}

.register-body .form-control:focus {
    border-color: #087cff;
    box-shadow: 0 0 0 3px rgba(8,124,255,0.12);
}

/* FILE INPUT */

.register-body input[type="file"] {
    cursor: pointer;
}

.register-body small {
    display: block;
    margin-top: 8px;
    font-size: 12px;
}

/* REGISTER BUTTON */

.register-btn {
    width: 100%;
    height: 48px;
    background: #030f29;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    transition: 0.3s;
    cursor: pointer;
}

.register-btn:hover {
    background: #087cff;
    color: white;
    transform: translateY(-2px);
}

/* INVALID FEEDBACK */

.register-body .invalid-feedback {
    display: block;
    font-size: 13px;
}

/* LOGIN LINK */

.login-link {
    color: #087cff;
    text-decoration: none;
    font-weight: 600;
}

.login-link:hover {
    text-decoration: underline;
}

/* FOOTER */

.footer {
    margin-top: 0 !important;
}

/* RESPONSIVE */

@media(max-width: 576px) {

    .register-section {
        min-height: 70vh;
        padding: 35px 15px;
    }

    .register-card {
        border-radius: 14px;
    }

    .register-header {
        padding: 28px 15px;
    }

    .register-header h2 {
        font-size: 25px;
    }

    .register-body {
        padding: 25px 20px;
    }

}

</style>


<!-- REGISTER SECTION -->

<div class="register-section">

    <div class="register-card">

        <!-- HEADER -->

        <div class="register-header">

            <h2>Create Account</h2>

            <p>Register to get started with BIKE SHOP</p>

        </div>


        <!-- BODY -->

        <div class="register-body">

            <form method="POST"
                  action="{{ route('register') }}"
                  enctype="multipart/form-data">

                @csrf


                <!-- NAME -->

                <div class="mb-3">

                    <label for="name" class="form-label">
                        Name
                    </label>

                    <input
                        id="name"
                        type="text"
                        class="form-control @error('name') is-invalid @enderror"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                        autocomplete="name"
                        autofocus
                    >

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- PHONE -->

                <div class="mb-3">

                    <label for="phone" class="form-label">
                        Phone
                    </label>

                    <input
                        id="phone"
                        type="text"
                        class="form-control @error('phone') is-invalid @enderror"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Enter your phone number"
                        required
                        autocomplete="tel"
                    >

                    @error('phone')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- ADDRESS -->

                <div class="mb-3">

                    <label for="address" class="form-label">
                        Address
                    </label>

                    <textarea
                        id="address"
                        name="address"
                        rows="3"
                        class="form-control @error('address') is-invalid @enderror"
                        placeholder="Enter your address"
                        required
                    >{{ old('address') }}</textarea>

                    @error('address')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- EMAIL -->

                <div class="mb-3">

                    <label for="email" class="form-label">
                        Email Address
                    </label>

                    <input
                        id="email"
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        required
                        autocomplete="email"
                    >

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- PROFILE IMAGE -->

                <div class="mb-3">

                    <label for="profile" class="form-label">
                        <i class="bi bi-image me-1"></i>
                        Profile Image (Optional)
                    </label>

                    <input
                        id="profile"
                        type="file"
                        accept="image/jpeg,image/png,image/jpg,image/webp"
                        class="form-control @error('profile') is-invalid @enderror"
                        name="profile"
                    >

                    @error('profile')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Allowed: JPG, JPEG, PNG, WEBP (Maximum 2MB)
                    </small>

                </div>


                <!-- PASSWORD -->

                <div class="mb-3">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        name="password"
                        placeholder="Create your password"
                        required
                        autocomplete="new-password"
                    >

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- CONFIRM PASSWORD -->

                <div class="mb-4">

                    <label for="password-confirm" class="form-label">
                        Confirm Password
                    </label>

                    <input
                        id="password-confirm"
                        type="password"
                        class="form-control"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        required
                        autocomplete="new-password"
                    >

                </div>


                <!-- SUBMIT BUTTON -->

                <button type="submit" class="register-btn">

                    <i class="bi bi-person-plus-fill me-2"></i>

                    Create Account

                </button>


                <!-- LOGIN LINK -->

                <p class="text-center mt-4 mb-0">

                    Already have an account?

                    <a href="{{ route('login') }}" class="login-link">
                        Login
                    </a>

                </p>

            </form>

        </div>

    </div>

</div>

@endsection
