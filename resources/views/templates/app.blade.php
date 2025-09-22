<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf_token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    {{-- <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css"  rel="stylesheet" /> --}}
    @stack('style')
    <style>
        /* Navbar styling */
        .navbar {
            background-color: #343a40; /* Warna utama navbar */
            padding: 1rem;
        }
        .navbar-brand {
            color: #ffffff;
            font-size: 1.5rem;
            font-weight: bold;
            text-transform: uppercase;
            display: flex;
            align-items: center;
        }
        .navbar-brand img {
            margin-right: 10px;
            border-radius: 50%;
            border: 2px solid white;
        }
        .navbar-nav .nav-link {
            color: #d1d1d1; /* Warna teks default */
            font-size: 1rem;
            margin: 0 0.5rem;
            transition: color 0.3s ease, background-color 0.3s ease;
        }
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: #ffffff;
            background-color: #495057; /* Warna saat hover/aktif */
            border-radius: 5px;
            padding: 0.4rem 0.8rem;
        }
        .navbar-toggler {
            border: none;
            background-color: #ffffff;
        }
        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* Logout button */
        .logout-btn {
            color: white;
            background-color: #dc3545;
            border: none;
            border-radius: 20px;
            padding: 0.4rem 1rem;
            transition: all 0.3s ease;
        }
        .logout-btn:hover {
            background-color: #c82333;
            box-shadow: 0px 4px 8px rgba(220, 53, 69, 0.4);
        }
    </style>
</head>
<body>
@if (Auth::check())
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('assets/images/pengaduan.png') }}" style="width: 50px;">
                Pengaduan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    
                    {{-- Khusus guest --}}
                    @if (Auth()->user()->role == 'guest')
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('landing-page') ? 'active' : '' }}" href="{{ route('landing-page') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('report') ? 'active' : '' }}" href="{{ route('report') }}">Report</a>
                    </li>
                    @endif
                    {{-- Khusus head-staff --}}
                    @if (Auth()->user()->role == 'head-staff')
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('grafik') ? 'active' : '' }}" href="{{ route('grafik') }}">Grafik</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('user') ? 'active' : '' }}" href="{{ route('user') }}">Kelola Akun</a>
                    </li>
                    @endif
                    {{-- Khusus staff --}}
                    {{-- @if (Auth()->user()->role == 'staff')
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('dashboard.staff') ? 'active' : '' }}" href="{{ route('dashboard.staff') }}">pengaduan masyarakat</a>
                    </li>
                    @endif --}}
                </ul>
                <li class="nav-item d-flex">
                    <a class="nav-link logout-btn" href="{{ route('logout') }}">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </li>
            </div>
        </div>
    </nav>
@endif

<div class="container mt-5">
    {{-- Wadah untuk konten dinamis --}}
    @yield('content-dinamis')
</div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
@stack('script')
</body>
</html>
