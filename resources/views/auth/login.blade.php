<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan SMKN 1 Cianjur</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo-smakzie.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #1E3A8A 0%, #2E8B57 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 450px;
            width: 100%;
        }
        .logo-login {
            width: 100px;
            height: 100px;
            object-fit: contain;
            margin: 0 auto;
            display: block;
        }
        h1 {
            color: #1E3A8A;
            font-weight: bold;
            text-align: center;
            margin-bottom: 5px;
            font-size: 1.8rem;
        }
        .school-name {
            color: #2E8B57;
            font-weight: 600;
            text-align: center;
            margin-bottom: 10px;
        }
        .btn-login {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            border: 2px solid #2E8B57;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            color: #1a237e;
        }
        .btn-login:hover {
            background: #FFD700;
            color: #1a237e;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <img src="{{ asset('assets/logo-smakzie.png') }}"
            alt="Logo SMKN 1 Cianjur"
            class="logo-login">

        <h1>Perpustakaan</h1>
        <p class="school-name">SMKN 1 CIANJUR</p>
        <p class="text-center text-muted mb-4">Silakan login untuk melanjutkan</p>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-person"></i> Username
                </label>
                <input type="text" class="form-control" name="username" value="{{ old('username') }}" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-lock"></i> Password
                </label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
        </form>

        <div class="text-center mt-3">
            <p class="text-muted">Belum punya akun? <a href="{{ route('register') }}">Daftar disini</a></p>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>