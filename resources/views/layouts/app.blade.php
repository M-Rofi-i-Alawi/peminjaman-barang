<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - SMKN 1 Cianjur</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo-smakzie.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

 <style>
        :root {
            --primary-color: #FFD700;
            --secondary-color: #2E8B57;
            --accent-color: #1E3A8A;
            --dark-blue: #1a237e;
        }

        body {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            padding-bottom: 50px;
        }

        .navbar {
            background: linear-gradient(135deg, var(--accent-color) 0%, var(--secondary-color) 100%) !important;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            padding: 1rem 0;
            min-height: 100px; /* supaya logo besar tidak kepotong */
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* 🔥 INI YANG DIPERBAIKI */
        .logo-navbar {
            width: 70px;
            height: 70px;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }
        .nav-link.active {
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            font-weight: 600;
        }

        .dropdown-menu {
            border: none;
            border-radius: 12px;
            margin-top: 10px;
        }

        .dropdown-item {
            padding: 10px 20px;
            transition: all 0.3s;
        }

        .dropdown-item:hover {
            background: rgba(46, 139, 87, 0.1);
            color: var(--secondary-color);
            padding-left: 25px;
        }

        .dropdown-item i {
            width: 20px;
            margin-right: 8px;
        }

        .user-avatar {
            display: flex;
            align-items: center;
        }

        .main-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 15px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            margin-bottom: 20px;
            background: white;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #FFA500 100%);
            color: var(--dark-blue);
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
            font-weight: 700;
            font-size: 1.2rem;
            border-bottom: 3px solid var(--secondary-color);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, #FFA500 100%);
            border: 2px solid var(--secondary-color);
            color: var(--dark-blue);
            font-weight: 600;
        }

        .btn-primary:hover {
            background: var(--primary-color);
            border-color: var(--secondary-color);
            color: var(--dark-blue);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border-left: 5px solid var(--primary-color);
        }

        .stat-card h3 {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--secondary-color);
        }

        .badge {
            padding: 6px 12px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .nav-link {
            font-weight: 500;
            transition: all 0.3s;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
        }

        .table thead {
            background: linear-gradient(135deg, var(--primary-color) 0%, #FFA500 100%);
            color: var(--dark-blue);
        }

        .table thead th {
            font-weight: 700;
            border: none;
        }
        .dashboard-hero {
            background: linear-gradient(135deg, #1E3A8A 0%, #2E8B57 100%);
            border-radius: 18px;
            color: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            position: relative;
            overflow: hidden;
        }

        .dashboard-hero::after {
            content: '';
            position: absolute;
            top: -40%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            background: rgba(255, 215, 0, 0.9);
            color: #1a237e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .welcome-box {
            background: rgba(255,255,255,0.15);
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 500;
            display: inline-block;
        }

    </style>


    @stack('styles')  <!-- ← Untuk CSS tambahan dari child pages -->
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid px-4">
            <!-- Logo & Brand -->
            <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
                <img src="{{ asset('assets/logo-smakzie.png') }}"
                    alt="Logo SMKN 1 Cianjur"
                    class="logo-navbar">

                <div class="d-flex flex-column">
                    <span style="font-size: 2rem; font-weight: 900; line-height: 1.2;">Perpustakaan SMKN 1 Cianjur</span>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Menu Navigasi -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}" href="{{ route('kategori.index') }}">
                            <i class="bi bi-tags"></i> Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}" href="{{ route('barang.index') }}">
                            <i class="bi bi-book"></i> Koleksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}" href="{{ route('peminjaman.index') }}">
                            <i class="bi bi-bookmark-check"></i> Peminjaman
                        </a>
                    </li>
                </ul>

                <!-- User Profile Dropdown -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center"
                        href="#"
                        id="userDropdown"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                            <i class="bi bi-person-circle fs-4 me-2"></i>
                            {{ Auth::user()->username ?? 'Admin' }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown" style="min-width: 250px;">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                    <i class="bi bi-person-gear"></i> Profil Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.password') }}">
                                    <i class="bi bi-key"></i> Ubah Password
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <div class="main-container">
        <!-- Notifikasi SweetAlert - TENGAH LAYAR -->
        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#2E8B57'
                });
            </script>
        @endif

        @if(session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '{{ session('error') }}',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545'
                });
            </script>
        @endif

        @if($errors->any())
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal!',
                    html: '<ul style="text-align: left;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545'
                });
            </script>
        @endif

        @yield('content')  <!-- ← Konten halaman muncul disini -->
    </div>

    <!-- Load JavaScript Libraries DULU -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- BARU load custom scripts dari child pages -->
    @stack('scripts')  <!-- ← JavaScript dari @push('scripts') muncul disini -->
</body>
</html>
