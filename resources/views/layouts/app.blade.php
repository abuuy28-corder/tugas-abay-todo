<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TUGAS APP</title>
    
    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        /* Global Font */
        body, .btn, .nav-link, h1, h2, h3, p {
            font-family: 'Poppins', sans-serif;
        }

        /* 🌸 Background Pink Gradient + Animation Bergerak */
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #ffe6f2, #ffd1e8, #ffc4df, #ffbadb, #ffd1ec);
            background-size: 350% 350%;
            animation: bgMove 12s ease-in-out infinite;
        }

        @keyframes bgMove {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* 🌸 Navbar Glassmorphism Pink */
        .navbar-custom {
            background: rgba(255, 182, 218, 0.32);
            backdrop-filter: blur(15px) brightness(1.15);
            -webkit-backdrop-filter: blur(15px) brightness(1.15);
            border-bottom: 1px solid rgba(255, 182, 218, 0.45);
            box-shadow: 0 4px 20px rgba(255, 120, 172, 0.20);

            background-size: 200% 200%;
            animation: navGlow 6s ease-in-out infinite;
        }

        @keyframes navGlow {
            0%   { background-position: 0% 0%; }
            50%  { background-position: 100% 100%; }
            100% { background-position: 0% 0%; }
        }

        .navbar-brand {
            font-size: 1.6rem;
            font-weight: 700;
            color: #ff5fa2 !important;
            text-shadow: 0 2px 10px rgba(255, 125, 175, 0.5);
        }

        .navbar-nav .nav-link {
            color: #5e4a4a !important;
            font-weight: 500;
            padding: 10px 18px;
            border-radius: 12px;
            transition: 0.25s;
            margin: 0 4px;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(255, 145, 193, 0.25);
            color: #ff338d !important;
            transform: translateY(-2px);
        }

        .navbar-nav .nav-link.active {
            background: #ff8aba;
            color: white !important;
            box-shadow: 0 3px 12px rgba(255, 115, 170, 0.35);
        }

        /* Dropdown */
        .dropdown-menu {
            background: rgba(255, 230, 243, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            border: 1px solid #ffc0dd;
        }

        .dropdown-item:hover {
            background: #ffb3d6;
            color: #fff !important;
        }

        /* Main Content */
        .main-content {
            padding: 2rem;
            margin-top: 80px;
        }

        /* 🌸 Card Aesthetic + Floating Animation */
        .card {
            background: #ffeef6;
            border: 1px solid #f3c6dc;
            border-radius: 1rem;
            color: #5a4a4a;
            box-shadow: 0 4px 12px rgba(255, 182, 218, 0.4);
            animation: cardFloat 5s ease-in-out infinite;
        }

        @keyframes cardFloat {
            0%   { transform: translateY(0); }
            50%  { transform: translateY(-4px); }
            100% { transform: translateY(0); }
        }

        /* Buttons */
        .btn-primary {
            background-color: #ff99c8;
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 12px;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #ff79b3;
            box-shadow: 0px 6px 15px rgba(255, 120, 170, 0.45);
        }

        .btn-secondary {
            background-color: #ffd6e8;
            border: 1px solid #ff99c8;
            border-radius: 12px;
            transition: 0.3s;
        }

        .btn-secondary:hover {
            background-color: #ffb3d6;
            color: white;
        }

        /* Input */
        input.form-control {
            background: #fff0f7;
            border: 1px solid #fab6d9;
            color: #5a4a4a;
            border-radius: 12px;
        }

        input.form-control:focus {
            border-color: #ff99c8;
            box-shadow: 0 0 9px rgba(255, 153, 200, 0.6);
        }
    </style>
</head>
<body>

<!-- 🌸 TOP NAVBAR AESTHETIC -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top px-4 py-2">
    <a class="navbar-brand" href="{{ route('lists.index') }}">
        <i class="fas fa-clipboard-list"></i> TUGAS APP
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
        <i class="fas fa-bars" style="color:#ff5fa2;"></i>
    </button>

    <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav ms-auto align-items-center">

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('lists.index') ? 'active' : '' }}"
                   href="{{ route('lists.index') }}">
                   Daftar
                </a>
            </li>

            <!-- Dropdown Semua -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle 
                   {{ request()->routeIs('tasks.all') ? 'active' : '' }}"
                   href="#" data-bs-toggle="dropdown">
                    Semua
                </a>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>
                        <a class="dropdown-item {{ request()->get('filter')=='all' ? 'active' : '' }}"
                           href="{{ route('tasks.all', ['filter'=>'all']) }}">
                           Semua Tugas
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item {{ request()->get('filter')=='pending' ? 'active' : '' }}"
                           href="{{ route('tasks.all', ['filter'=>'pending']) }}">
                           Tertunda
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item {{ request()->get('filter')=='completed' ? 'active' : '' }}"
                           href="{{ route('tasks.all', ['filter'=>'completed']) }}">
                           Selesai
                        </a>
                    </li>

                </ul>
            </li>

        </ul>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
