@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">

    <div class="card shadow-sm border-0" style="width: 420px;">
        <div class="card-body p-4">

            {{-- HEADER --}}
            <h2 class="fw-bold text-center mb-4">Reset Password</h2>

            {{-- STATUS MESSAGE --}}
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- RESET FORM --}}
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                {{-- EMAIL --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           required
                           autofocus>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- SEND RESET LINK BUTTON --}}
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    Send Password Reset Link
                </button>
            </form>

            {{-- BACK TO LOGIN --}}
            <div class="text-center mt-3">
                <small class="text-muted">
                    Remember your password?
                    <a href="{{ route('login') }}" class="text-decoration-none">Login</a>
                </small>
            </div>

        </div>
    </div>

</div>
@endsection
