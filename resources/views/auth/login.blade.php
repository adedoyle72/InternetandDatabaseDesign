@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">

    <div class="card shadow-sm border-0" style="width: 420px;">
        <div class="card-body p-4">

            {{-- HEADER --}}
            <h2 class="fw-bold text-center mb-4"
                data-bs-toggle="tooltip"
                title="Log in to access your private dashboard and projects">
                Login
            </h2>

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert"
                     data-bs-toggle="tooltip"
                     title="Your previous action was successful">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- LOGIN FORM --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- EMAIL --}}
                <div class="mb-3">
                    <label for="email"
                           class="form-label fw-semibold"
                           data-bs-toggle="tooltip"
                           title="Enter the email address associated with your account">
                        Email
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           data-bs-toggle="tooltip"
                           title="Your login email">

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div class="mb-3">
                    <label for="password"
                           class="form-label fw-semibold"
                           data-bs-toggle="tooltip"
                           title="Enter your account password">
                        Password
                    </label>

                    <div class="input-group">
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               required
                               data-bs-toggle="tooltip"
                               title="Your account password">

                        <button type="button"
                                class="btn btn-outline-secondary"
                                id="togglePassword"
                                data-bs-toggle="tooltip"
                                title="Show or hide your password">
                            Show
                        </button>
                    </div>

                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- FORGOT PASSWORD --}}
                <div class="mb-3 text-end">
                    <a href="{{ route('password.request') }}"
                       class="text-decoration-none"
                       data-bs-toggle="tooltip"
                       title="Reset your password if you cannot access your account">
                        Forgot your password?
                    </a>
                </div>

                {{-- LOGIN BUTTON --}}
                <button type="submit"
                        class="btn btn-primary w-100 fw-semibold"
                        data-bs-toggle="tooltip"
                        title="Log in to your account">
                    Login
                </button>

            </form>

            {{-- REGISTER LINK --}}
            <div class="text-center mt-3">
                <small class="text-muted">
                    Don't have an account?
                    <a href="{{ route('register') }}"
                       class="text-decoration-none"
                       data-bs-toggle="tooltip"
                       title="Create a new account">
                        Register
                    </a>
                </small>
            </div>

        </div>
    </div>

</div>

{{-- SHOW / HIDE PASSWORD SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    toggle.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        toggle.textContent = type === 'password' ? 'Show' : 'Hide';
    });
});
</script>

@endsection
