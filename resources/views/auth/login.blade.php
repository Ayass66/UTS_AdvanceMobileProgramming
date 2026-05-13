<!DOCTYPE html>
<html>
<head>
    <title>Login - GIS Lansia</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            height: 100vh;
            overflow: hidden;
        }

        .login-card {
            border-radius: 15px;
            padding: 30px;
            border: none;
        }

        .form-control {
            border-radius: 10px;
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
        }

        .btn-custom {
            border-radius: 10px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-custom:hover {
            transform: scale(1.02);
        }

        .logo {
            width: 100px;
            object-fit: contain;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-lg login-card" style="width: 400px;">

        <!-- LOGO -->
        <div class="text-center mb-3">

            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" class="logo mb-2" alt="Logo">
            @endif

            <h5 class="fw-bold">GIS LANSIA</h5>
            <small class="text-muted">Sistem Informasi Lansia</small>
        </div>
        <!-- ERROR -->
        @if(session('error'))
            <div class="alert alert-danger text-center">
                {{ session('error') }}
            </div>
        @endif
        <form method="POST" action="/login">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        required
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="btn btn-dark w-100 btn-custom">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>

        </form>

    </div>

</div>

</body>
</html>