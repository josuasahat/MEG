<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - PT Main Epic Global</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #0a111f;
            position: fixed;
            top: 0; left: 0; bottom: 0;
        }
        .sidebar .brand { color: #fff; padding: 1.5rem; border-bottom: 1px solid rgba(255,255,255,.06); }
        .sidebar .nav-link { color: #94a3b8; padding: .7rem 1.5rem; border-radius: 0; display: flex; align-items: center; gap: .6rem; }
        .sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,.05); }
        .sidebar .nav-link.active { color: #d89319; background: rgba(216,147,25,.1); border-right: 3px solid #d89319; }
        .main-content { margin-left: 260px; padding: 2rem; }
        .topbar { background: #fff; border-radius: .75rem; }
        .badge-gold { background: #d89319; }
        .text-gold { color: #d89319; }
        .btn-brand { background: #d89319; color: #0a111f; font-weight: 600; border: none; }
        .btn-brand:hover { background: #c07f10; color: #0a111f; }
        @media (max-width: 768px) {
            .sidebar { width: 100%; min-height: auto; position: relative; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="sidebar d-none d-md-block">
        <div class="brand d-flex align-items-center gap-2">
            <img src="{{ asset('storage/logo.png') }}" alt="PT Main Epic Global" style="width:176px;height:126px;object-fit:contain;border-radius:17px;padding:2px;">
            <span class="fw-bold text-white"><span class="text-gold"></span></span>
        </div>
        <nav class="nav flex-column py-3">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Layanan
            </a>
            <a href="{{ route('admin.portfolios.index') }}" class="nav-link {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}">
                <i class="bi bi-briefcase"></i> Portofolio
            </a>
            <a href="{{ route('admin.team.index') }}" class="nav-link {{ request()->routeIs('admin.team.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Tim
            </a>
            <a href="{{ route('admin.partners.index') }}" class="nav-link {{ request()->routeIs('admin.partners.*') ? 'active' : '' }}">
                <i class="bi bi-diagram-3"></i> Partner/Klien
            </a>
            <a href="{{ route('admin.certifications.index') }}" class="nav-link {{ request()->routeIs('admin.certifications.*') ? 'active' : '' }}">
                <i class="bi bi-patch-check"></i> Sertifikat & Penghargaan
            </a>
            <a href="{{ route('admin.company-values.index') }}" class="nav-link {{ request()->routeIs('admin.company-values.*') ? 'active' : '' }}">
                <i class="bi bi-heart"></i> Nilai Perusahaan
            </a>
            <a href="{{ route('admin.advantages.index') }}" class="nav-link {{ request()->routeIs('admin.advantages.*') ? 'active' : '' }}">
                <i class="bi bi-stars"></i> Keunggulan Perusahaan
            </a>
            <a href="{{ route('admin.messages.index') }}" class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i> Pesan Masuk
            </a>
            <a href="{{ route('admin.settings.edit') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i> Pengaturan Konten
            </a>
            <hr class="text-secondary mx-3">
            <a href="{{ route('home') }}" target="_blank" class="nav-link">
                <i class="bi bi-box-arrow-up-right"></i> Lihat Website
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </button>
            </form>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center p-3 mb-4 shadow-sm">
            <h5 class="mb-0">@yield('title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle fs-4 text-secondary"></i>
                <span class="text-muted small">{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
