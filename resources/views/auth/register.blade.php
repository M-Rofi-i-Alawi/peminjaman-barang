<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Inventaris Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .register-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 450px;
            width: 100%;
        }
        .icon-wrapper {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .icon-wrapper i {
            font-size: 40px;
            color: white;
        }
        h1 {
            color: #667eea;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            color: white;
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="icon-wrapper">
            <i class="bi bi-person-plus"></i>
        </div>
        <h1>Daftar Akun</h1>
        <p class="text-center text-muted mb-4">Buat akun baru untuk menggunakan sistem</p>

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-person"></i> Username
                </label>
                <input type="text" class="form-control" name="username" value="{{ old('username') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-lock"></i> Password
                </label>
                <input type="password" class="form-control" name="password" required>
                <small class="text-muted">Minimal 6 karakter</small>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-lock-fill"></i> Konfirmasi Password
                </label>
                <input type="password" class="form-control" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn btn-register">
                <i class="bi bi-person-check"></i> Daftar
            </button>
        </form>

        <div class="text-center mt-3">
            <p class="text-muted">Sudah punya akun? <a href="{{ route('login') }}">Login disini</a></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>