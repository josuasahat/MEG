<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PT Main Epic Global</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #eef2f9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 1.5rem;
            box-shadow: 0 20px 45px -15px rgba(32,62,122,.18);
        }
        .login-card .form-control {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #1e293b;
        }
        .login-card .form-control:focus {
            background: #fff;
            border-color: #d89319;
            color: #1e293b;
            box-shadow: 0 0 0 0.2rem rgba(216,147,25,.2);
        }
        .login-card label { color: #475569; }
        .brand-title { color: #203e7a; }
        .btn-brand {
            background: #d89319;
            border: none;
            color: #fff;
            font-weight: 600;
        }
        .btn-brand:hover { background: #203e7a; color: #fff; }
        .top-accent { height: 6px; background: linear-gradient(90deg, #203e7a, #59b0ba, #d89319); border-radius: 1.5rem 1.5rem 0 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="login-card overflow-hidden">
                    <div class="top-accent"></div>
                    <div class="p-5">
                        <div class="text-center mb-4">
                            <img src="{{ asset('storage/logo.png') }}" alt="PT Main Epic Global" class="mb-3" style="width:114px;height:auto;">
                            <h4 class="brand-title fw-bold mb-1">Admin Panel</h4>
                            <p class="text-secondary small mb-0">Masuk untuk mengelola konten website</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger py-2 small">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-secondary small" for="remember">Ingat saya</label>
                            </div>
                            <button type="submit" class="btn btn-brand w-100 py-2">Masuk</button>
                        </form>
                    </div>
                </div>
                <p class="text-center text-secondary small mt-3">&copy; {{ date('Y') }} PT Main Epic Global</p>
            </div>
        </div>
    </div>
</body>
</html>
