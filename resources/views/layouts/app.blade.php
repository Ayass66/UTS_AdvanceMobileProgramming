<!DOCTYPE html>
<html>
<head>
    <title>GIS Lansia</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
        body {
            overflow-x: hidden;
            background-color: #f8f9fc;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
        }

        .nav-link {
            border-radius: 8px;
            transition: 0.2s;
        }

        .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
        }

        .logo-img {
            width: 100px;
            object-fit: contain;
        }
    </style>
</head>

<body>

<div class="d-flex">

   <!-- SIDEBAR -->
<div class="bg-dark text-white p-3 sidebar">

    <!-- LOGO -->
    <div class="text-center mb-3">

        @if(file_exists(public_path('images/logo.png')))
            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo"
                 class="mb-2 rounded-circle border border-light p-1 logo-img">
        @endif

        <h6 class="fw-bold mb-0">GIS LANSIA</h6>
        <small>Kabupaten</small>
    </div>

    <hr>

    <ul class="nav flex-column">

        {{-- DASHBOARD --}}
        @if(auth()->check() && auth()->user()->role == 'admin')
        <li class="nav-item mb-2">
            <a href="/dashboard"
               class="nav-link text-white {{ request()->is('dashboard') ? 'bg-primary' : '' }}">

                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>
        @endif

        {{-- LANSIA --}}
        <li class="nav-item mb-2">
            <a href="/lansia"
               class="nav-link text-white {{ request()->is('lansia*') ? 'bg-primary' : '' }}">

                <i class="bi bi-people-fill me-2"></i>
                Lansia
            </a>
        </li>

        {{-- PENGGUNA --}}
        @if(auth()->check() && auth()->user()->role == 'admin')
        <li class="nav-item mb-2">
            <a href="/pengguna"
               class="nav-link text-white">

                <i class="bi bi-person-fill me-2"></i>
                Pengguna
            </a>
        </li>
        @endif

        {{-- PERAN & IZIN --}}
        @if(auth()->check() && auth()->user()->role == 'admin')
        <li class="nav-item mb-2">
            <a href="/roles"
               class="nav-link text-white">

                <i class="bi bi-shield-lock-fill me-2"></i>
                Peran & Izin
            </a>
        </li>
        @endif

        {{-- LOGOUT --}}
        <li class="nav-item mt-3">

            <form action="/logout" method="POST">
                @csrf

                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>

        </li>

    </ul>

</div>

    <!-- CONTENT -->
    <div class="p-4 w-100">
        @yield('content')
    </div>

</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

</body>
</html>