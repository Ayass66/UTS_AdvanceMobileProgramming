<!DOCTYPE html>
<html>
<head>
    <title>Petugas - GIS Lansia</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Leaflet CSS -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
        body {
            background: #f4f6f9;
            overflow-x: hidden;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #198754;
        }

        .nav-link {
            color: white;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: 0.2s;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        .logo-img {
            width: 90px;
            object-fit: contain;
        }
    </style>
</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar text-white p-3">

        <!-- PROFILE -->
        <div class="text-center mb-4">

            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}"
                     class="rounded-circle border border-light p-1 mb-2 logo-img"
                     alt="Logo">
            @endif

            <h5 class="fw-bold">PETUGAS</h5>

            @auth
                <span class="badge bg-light text-dark">
                    {{ auth()->user()->name }}
                </span>
            @endauth

        </div>

        <hr>

        <ul class="nav flex-column">

            <!-- MENU -->
             <li class="nav-item mb-2">

    <a href="/dashboard"
       class="nav-link text-white">

        <i class="bi bi-speedometer2 me-2"></i>
        Dashboard
    </a>

</li>
            <li class="nav-item mb-2">
                <a href="/lansia"
                   class="nav-link {{ request()->is('lansia*') ? 'bg-success' : '' }}">

                    <i class="bi bi-people-fill me-2"></i>
                    Data Lansia
                </a>
            </li>

            <!-- LOGOUT -->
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