@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">

    <div class="card shadow-sm border-0" style="width: 420px;">
        <div class="card-body p-4">

            {{-- HEADER --}}
            <h2 class="fw-bold text-center mb-4"
                data-bs-toggle="tooltip"
                title="Create a new account to access private project features">
                Register
            </h2>

            {{-- ERROR MESSAGE --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert"
                     data-bs-toggle="tooltip"
                     title="Please correct the highlighted errors">
                    {{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- REGISTER FORM --}}
            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- USERNAME --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold"
                           data-bs-toggle="tooltip"
                           title="Choose a unique username for your account">
                        Username
                    </label>

                    <input type="text"
                           name="username"
                           class="form-control"
                           value="{{ old('username') }}"
                           required
                           autofocus
                           data-bs-toggle="tooltip"
                           title="Your public username (max 255 characters)">
                </div>

                {{-- EMAIL --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold"
                           data-bs-toggle="tooltip"
                           title="Enter a valid email address for login and notifications">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           required
                           data-bs-toggle="tooltip"
                           title="Your unique contact email address">
                </div>

                {{-- PASSWORD --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold"
                           data-bs-toggle="tooltip"
                           title="Create a strong password for your account">
                        Password
                    </label>

                    <div class="input-group">
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               required
                               data-bs-toggle="tooltip"
                               title="Minimum 8 characters with numbers and special charactors recommended">

                        <button type="button"
                                class="btn btn-outline-secondary"
                                id="togglePassword"
                                data-bs-toggle="tooltip"
                                title="Show or hide your password">
                            Show
                        </button>
                    </div>
                </div>

                {{-- CONFIRM PASSWORD --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold"
                           data-bs-toggle="tooltip"
                           title="Re-enter your password to confirm it">
                        Confirm Password
                    </label>

                    <div class="input-group">
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control"
                               required
                               data-bs-toggle="tooltip"
                               title="Must match the password above">

                        <button type="button"
                                class="btn btn-outline-secondary"
                                id="togglePasswordConfirm"
                                data-bs-toggle="tooltip"
                                title="Show or hide your confirmation password">
                            Show
                        </button>
                    </div>

                    {{-- LIVE MATCH WARNING --}}
                    <small id="passwordWarning" class="text-danger d-none">
                        Passwords do not match
                    </small>
                </div>

                {{-- REGISTER BUTTON --}}
                <button type="submit"
                        id="registerButton"
                        class="btn btn-primary w-100 fw-semibold"
                        data-bs-toggle="tooltip"
                        title="Create your new account">
                    Register
                </button>

            </form>

            {{-- LOGIN LINK --}}
            <div class="text-center mt-3">
                <small class="text-muted">
                    Already have an account?
                    <a href="{{ route('login') }}"
                       class="text-decoration-none"
                       data-bs-toggle="tooltip"
                       title="Go to the login page">
                        Login
                    </a>
                </small>
            </div>

        </div>
    </div>

</div>

{{-- PASSWORD TOGGLE + MATCH VALIDATION --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
    const password = document.getElementById('password');
    const passwordConfirm = document.getElementById('password_confirmation');
    const warning = document.getElementById('passwordWarning');
    const registerButton = document.getElementById('registerButton');

    togglePassword.addEventListener('click', function () {
        const type = password.type === 'password' ? 'text' : 'password';
        password.type = type;
        togglePassword.textContent = type === 'password' ? 'Show' : 'Hide';
    });

    togglePasswordConfirm.addEventListener('click', function () {
        const type = passwordConfirm.type === 'password' ? 'text' : 'password';
        passwordConfirm.type = type;
        togglePasswordConfirm.textContent = type === 'password' ? 'Show' : 'Hide';
    });

    // Live password match validation
    function validateMatch() {
        if (password.value !== passwordConfirm.value) {
            warning.classList.remove('d-none');
            registerButton.disabled = true;
        } else {
            warning.classList.add('d-none');
            registerButton.disabled = false;
        }
    }

    password.addEventListener('input', validateMatch);
    passwordConfirm.addEventListener('input', validateMatch);
});
</script>

@endsection
