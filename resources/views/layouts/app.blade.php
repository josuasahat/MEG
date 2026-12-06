<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $settings['company_name'] ?? 'PT Main Epic Global' }}{{ !empty($settings['company_tagline']) ? ' | ' . $settings['company_tagline'] : '' }}</title>
    <meta name="description" content="{{ $settings['hero_subtitle'] ?? '' }}">
    <meta name="theme-color" content="#0e1a36">
    <meta property="og:title" content="{{ $settings['company_name'] ?? 'PT Main Epic Global' }}">
    <meta property="og:description" content="{{ $settings['hero_subtitle'] ?? '' }}">
    <meta property="og:type" content="website">
    <link rel="icon" href="{{ \App\Support\Media::logo() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anybody:wdth,wght@50..150,400..900&family=Plus+Jakarta+Sans:ital,wght@0,400..800;1,400..600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/meg/site.css') }}?v={{ @filemtime(public_path('assets/meg/site.css')) }}">
    <script>document.documentElement.classList.add('js');</script>

    {{-- Lucide icons: nama icon diisi dari admin (contoh: monitor, smartphone, layers) --}}
    <script src="{{ asset('assets/vendor/lucide.min.js') }}" defer></script>
    <script src="{{ asset('assets/meg/loom.js') }}?v={{ @filemtime(public_path('assets/meg/loom.js')) }}" defer></script>
    <script src="{{ asset('assets/meg/site.js') }}?v={{ @filemtime(public_path('assets/meg/site.js')) }}" defer></script>
</head>
<body>
    <a class="skip-link" href="#main">Langsung ke konten</a>
    @yield('content')
</body>
</html>
