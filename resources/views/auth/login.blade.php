
@extends('layouts.front')

@section('title', 'Login - Bike Shop')

@section('content')

<style>
    /* LOGIN SECTION */

    .login-section {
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

    /* LOGIN CARD */

    .login-card {
        width: 100%;
        max-width: 460px;
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        transition: 0.3s;
    }

    .login-card:hover {
        box-shadow: 0 20px 50px rgba(0,0,0,0.35);
    }

    /* HEADER */

    .login-header {
        background: #030f29;
        color: white;
        text-align: center;
        padding: 35px 20px;
    }

    .login-header h2 {
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .login-header p {
        color: #cccccc;
        margin: 0;
        font-size: 14px;
    }

    /* CARD BODY */

    .login-body {
        padding: 35px;
    }

    .login-body .form-label {
        font-weight: 600;
        color: #222;
        margin-bottom: 8px;
    }

    /* INPUT */

    .login-body .form-control {
        height: 48px;
        border-radius: 8px;
        border: 1px solid #ddd;
        padding: 10px 15px;
        font-size: 14px;
        transition: 0.3s;
    }

    .login-body .form-control:focus {
        border-color: #087cff;
        box-shadow: 0 0 0 3px rgba(8,124,255,0.12);
    }

    /* REMEMBER */

    .login-body .form-check {
        margin-top: 5px;
    }

    .login-body .form-check-input:checked {
        background-color: #087cff;
        border-color: #087cff;
    }

    /* LOGIN BUTTON */

    .login-btn {
        width: 100%;
        height: 48px;
        background: #030f29;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        transition: 0.3s;
    }

    .login-btn:hover {
        background: #087cff;
        color: white;
        transform: translateY(-2px);
    }

    /* FORGOT PASSWORD */

    .forgot-link {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #087cff;
        text-decoration: none;
        font-size: 14px;
    }

    .forgot-link:hover {
        text-decoration: underline;
    }

    /* FOOTER SPACING */

    .footer {
        margin-top: 0 !important;
    }

    /* RESPONSIVE */

    @media(max-width: 576px) {

        .login-section {
            min-height: 70vh;
            padding: 35px 18px;
        }

        .login-card {
            border-radius: 14px;
        }

        .login-header {
            padding: 28px 15px;
        }

        .login-header h2 {
            font-size: 25px;
        }

        .login-body {
            padding: 25px 20px;
        }
    }

</style>


<div class="login-section">

    <div class="login-card">

        <!-- HEADER -->

        <div class="login-header">

            <h2>Welcome Back!</h2>

            <p>Login to your Bike Shop account</p>

        </div>


        <!-- BODY -->

        <div class="login-body">

            <form method="POST" action="{{ route('login') }}">

                @csrf

                <!-- EMAIL -->

                <div class="mb-4">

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
                        autofocus
                    >

                    @error('email')

                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>

                    @enderror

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
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >

                    @error('password')

                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>

                    @enderror

                </div>


                <!-- REMEMBER ME -->

                <div class="form-check mb-4">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="remember"
                        id="remember"
                        {{ old('remember') ? 'checked' : '' }}
                    >

                    <label class="form-check-label" for="remember">
                        Remember Me
                    </label>

                </div>


                <!-- LOGIN BUTTON -->

                <button type="submit" class="login-btn">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Login
                </button>


                <!-- FORGOT PASSWORD -->

                @if (Route::has('password.request'))

                    <a
                        class="forgot-link"
                        href="{{ route('password.request') }}"
                    >
                        Forgot Your Password?
                    </a>

                @endif

            </form>

        </div>

    </div>

</div>

@endsection
