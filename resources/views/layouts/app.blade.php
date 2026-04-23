<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    {{-- Dynamic page title with fallback --}}
    <title>{{ $title ?? 'Software Project Management' }}</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            background: #1e1e2f;
            color: #fff;
            padding-top: 20px;
            position: fixed;
            width: 240px;
            top: 0;
            left: 0;
        }

        .sidebar a {
            color: #cfd2da;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            transition: background 0.2s ease, padding-left 0.2s ease;
        }

        .sidebar a:hover {
            background: #34344a;
            color: #fff;
            padding-left: 28px;
        }

        /* Main content */
        .content {
            margin-left: 260px;
            padding: 0;
            width: calc(100% - 260px);
            max-width: 100%;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }
            .content {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>

<body>

{{-- ============================
     FIXED SIDEBAR NAVIGATION
     ============================ --}}
<div class="sidebar">
    <h4 class="text-center mb-4">Project Manager</h4>

    {{-- Authenticated user navigation --}}
    @auth
        <a href="{{ route('projects.index') }}"
           data-bs-toggle="tooltip"
           data-bs-placement="right"
           title="View and manage all your private projects">
            📁 All Projects (Private)
        </a>

        <a href="{{ route('projects.create') }}"
           data-bs-toggle="tooltip"
           data-bs-placement="right"
           title="Create a new project and add it to your workspace">
            ➕ Create New Project
        </a>

        <a href="#"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           data-bs-toggle="tooltip"
           data-bs-placement="right"
           title="Log out of your account securely"
           class="text-danger fw-semibold">
            🔒 Logout
        </a>

        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
            @csrf
        </form>
    @endauth

    {{-- Guest navigation --}}
    @guest
        <a href="{{ route('projects.public.index') }}"
           data-bs-toggle="tooltip"
           data-bs-placement="right"
           title="Browse all publicly available projects">
            🌐 View Public Projects
        </a>

        <a href="{{ route('login') }}"
           data-bs-toggle="tooltip"
           data-bs-placement="right"
           title="Log in to access your private dashboard">
            🔑 Login
        </a>

        <a href="{{ route('register') }}"
           data-bs-toggle="tooltip"
           data-bs-placement="right"
           title="Create a new account to manage your own projects">
            📝 Register
        </a>
    @endguest
</div>

{{-- ============================
     MAIN PAGE CONTENT
     ============================ --}}
<div class="content">
    @yield('content')
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

{{-- Enable tooltips --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

{{-- ============================
     SUCCESS MESSAGE TOAST
     ============================ --}}
@if(session('success'))
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
    <div class="toast align-items-center text-bg-success border-0 show">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endif

</body>
</html>
