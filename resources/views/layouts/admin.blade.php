<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Dashboard') | Admin PT Main Epic Global</title>
    <link rel="icon" href="{{ \App\Support\Media::logo() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anybody:wdth,wght@50..150,600..900&family=Plus+Jakarta+Sans:wght@400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/meg/admin.css') }}?v={{ @filemtime(public_path('assets/meg/admin.css')) }}">
    <script src="{{ asset('assets/vendor/lucide.min.js') }}" defer></script>
    <script src="{{ asset('assets/meg/admin.js') }}?v={{ @filemtime(public_path('assets/meg/admin.js')) }}" defer></script>
</head>
<body>
@php
    $userName = auth()->user()->name ?? 'Admin';
    $userInitials = collect(preg_split('/\s+/', trim($userName)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $menu = [
        'Ikhtisar' => [
            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
            ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'icon' => 'inbox', 'label' => 'Pesan masuk', 'count' => $unreadCount ?? 0],
        ],
        'Konten website' => [
            ['route' => 'admin.services.index', 'match' => 'admin.services.*', 'icon' => 'layers', 'label' => 'Layanan'],
            ['route' => 'admin.portfolios.index', 'match' => 'admin.portfolios.*', 'icon' => 'briefcase', 'label' => 'Portofolio'],
            ['route' => 'admin.team.index', 'match' => 'admin.team.*', 'icon' => 'users', 'label' => 'Tim'],
            ['route' => 'admin.partners.index', 'match' => 'admin.partners.*', 'icon' => 'handshake', 'label' => 'Partner & klien'],
            ['route' => 'admin.certifications.index', 'match' => 'admin.certifications.*', 'icon' => 'award', 'label' => 'Sertifikat & penghargaan'],
            ['route' => 'admin.company-values.index', 'match' => 'admin.company-values.*', 'icon' => 'gem', 'label' => 'Nilai perusahaan'],
            ['route' => 'admin.advantages.index', 'match' => 'admin.advantages.*', 'icon' => 'badge-check', 'label' => 'Keunggulan'],
        ],
        'Situs' => [
            ['route' => 'admin.settings.edit', 'match' => 'admin.settings.*', 'icon' => 'sliders-horizontal', 'label' => 'Pengaturan konten'],
        ],
    ];
@endphp

<div class="shell">
    <aside class="side" id="sidebar" aria-label="Menu admin">
        <a href="{{ route('admin.dashboard') }}" class="side__brand">
            <img class="side__logo" src="{{ \App\Support\Media::logo() }}" alt="" onerror="this.replaceWith(Object.assign(document.createElement('span'),{className:'side__mark',textContent:'MEG'}))">
            <span class="side__name">Main Epic Global<small>Studio konten</small></span>
        </a>
        <nav>
            @foreach ($menu as $group => $items)
                <div class="side__group">{{ $group }}</div>
                @foreach ($items as $item)
                    <a href="{{ route($item['route']) }}" class="side__link" @if (request()->routeIs($item['match'])) aria-current="page" @endif>
                        <i data-lucide="{{ $item['icon'] }}" aria-hidden="true"></i>
                        <span>{{ $item['label'] }}</span>
                        @if (!empty($item['count']))
                            <span class="side__count" aria-label="{{ $item['count'] }} belum dibaca">{{ $item['count'] }}</span>
                        @endif
                    </a>
                @endforeach
            @endforeach
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="side__link">
                <i data-lucide="external-link" aria-hidden="true"></i><span>Lihat website</span>
            </a>
        </nav>
        <div class="side__foot">
            <span class="avatar" aria-hidden="true">{{ $userInitials }}</span>
            <span class="side__user"><strong>{{ $userName }}</strong><span>Administrator</span></span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="side__logout" aria-label="Keluar" title="Keluar"><i data-lucide="log-out" aria-hidden="true"></i></button>
            </form>
        </div>
    </aside>
    <div class="scrim" aria-hidden="true"></div>

    <div class="main">
        <header class="top">
            <button type="button" class="top__menu" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false"><i data-lucide="menu" aria-hidden="true"></i></button>
            <div class="top__title">
                @hasSection('crumb')
                    <p class="top__crumb">@yield('crumb')</p>
                @endif
                <h1>@yield('title', 'Dashboard')</h1>
            </div>
            <div class="top__actions">@yield('actions')</div>
        </header>

        <main class="content" id="main">
            @if ($errors->any())
                <div class="note note--error" role="alert">
                    <i data-lucide="alert-triangle" aria-hidden="true"></i>
                    <div>
                        <strong>Data belum tersimpan. Perbaiki isian berikut:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<div class="toasts" aria-live="polite">
    @if (session('success'))
        <div class="toast" role="status">
            <i data-lucide="check-circle-2" aria-hidden="true"></i>
            <span>{{ session('success') }}</span>
            <button type="button" aria-label="Tutup notifikasi"><i data-lucide="x" aria-hidden="true"></i></button>
        </div>
    @endif
</div>

<dialog class="confirm" id="confirm" aria-labelledby="confirm-title">
    <div class="confirm__body">
        <div class="confirm__icon"><i data-lucide="trash-2" aria-hidden="true"></i></div>
        <h2 id="confirm-title">Hapus data ini?</h2>
        <p data-confirm-text></p>
    </div>
    <div class="confirm__foot">
        <button type="button" class="btn" data-cancel>Batal</button>
        <button type="button" class="btn btn--danger" data-accept style="background:var(--red);border-color:var(--red);color:#fff">Ya, hapus</button>
    </div>
</dialog>
</body>
</html>
