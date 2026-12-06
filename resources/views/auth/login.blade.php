<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Masuk | Admin PT Main Epic Global</title>
    <link rel="icon" href="{{ \App\Support\Media::logo() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anybody:wdth,wght@50..150,600..900&family=Plus+Jakarta+Sans:wght@400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/meg/admin.css') }}?v={{ @filemtime(public_path('assets/meg/admin.css')) }}">
    <style>
        .login { min-height: 100vh; display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(380px, .9fr); background: var(--white); }
        .login__art { position: relative; overflow: hidden; background: var(--ink); color: var(--white); display: flex; flex-direction: column; justify-content: space-between; padding: 2.5rem; isolation: isolate; }
        .login__art canvas { position: absolute; inset: 0; width: 100%; height: 100%; z-index: -2; }
        .login__art::before { content: ''; position: absolute; inset: 0; z-index: -1; background: linear-gradient(0deg, rgba(14, 26, 54, .95) 0%, rgba(14, 26, 54, .2) 55%, rgba(14, 26, 54, .6) 100%); pointer-events: none; }
        .login__quote { font-family: var(--f-display); font-weight: 750; font-variation-settings: 'wdth' 110; font-size: clamp(2rem, 3.6vw, 3.1rem); line-height: 1; margin: 0; max-width: 14ch; }
        .login__quote + p { color: #aab6d0; margin: 1rem 0 0; max-width: 40ch; }
        .login__panel { display: grid; place-items: center; padding: 2.5rem clamp(1.25rem, 5vw, 4rem); }
        .login__box { width: 100%; max-width: 380px; }
        .login__box h1 { font-family: var(--f-display); font-weight: 750; font-variation-settings: 'wdth' 104; font-size: 2rem; color: var(--ink); margin: 1.75rem 0 .35rem; line-height: 1.1; }
        .login__box > p { color: var(--muted); margin: 0 0 2rem; }
        .pw { position: relative; }
        .pw .input { padding-right: 3rem; }
        .pw button { position: absolute; right: 4px; top: 50%; transform: translateY(-50%); width: 40px; height: 40px; border: 0; background: none; border-radius: 8px; cursor: pointer; color: var(--muted); display: grid; place-items: center; }
        .pw button:hover { color: var(--navy); background: var(--paper); }
        .caps { font-size: .84rem; color: #93600a; font-weight: 600; margin-top: .4rem; }
        .remember { display: flex; align-items: center; gap: .55rem; font-size: .92rem; color: var(--muted); cursor: pointer; }
        .remember input { width: 18px; height: 18px; accent-color: var(--navy); }
        .login__foot { margin-top: 2.5rem; font-size: .85rem; color: var(--muted); display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
        .login__foot a { color: var(--muted); }
        @media (max-width: 860px) {
            .login { grid-template-columns: 1fr; }
            .login__art { min-height: 220px; padding: 1.5rem; }
            .login__quote { font-size: 1.8rem; }
            .login__quote + p { display: none; }
        }
    </style>
    <script src="{{ asset('assets/meg/loom.js') }}?v={{ @filemtime(public_path('assets/meg/loom.js')) }}" defer></script>
</head>
<body>
<main class="login">
    <section class="login__art" aria-hidden="true">
        <canvas id="loom"></canvas>
        <span class="side__mark" style="width:auto;padding:0 .75rem;align-self:flex-start">MEG</span>
        <div>
            <p class="login__quote">Setiap benang di tempatnya.</p>
            <p>Kelola layanan, portofolio, tim, dan pesan calon klien dari satu tempat.</p>
        </div>
    </section>

    <section class="login__panel">
        <div class="login__box">
            <img src="{{ \App\Support\Media::logo() }}" alt="PT Main Epic Global" style="height:56px;width:auto" onerror="this.remove()">
            <h1>Masuk ke studio konten</h1>
            <p>Gunakan akun admin PT Main Epic Global.</p>

            @if ($errors->any())
                <div class="note note--error" role="alert"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg><span>{{ $errors->first() }}</span></div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="form-grid" id="login-form">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" class="input" value="{{ old('email') }}" required autofocus autocomplete="username" @error('email') aria-invalid="true" @enderror>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <div class="pw">
                        <input id="password" type="password" name="password" class="input" required autocomplete="current-password">
                        <button type="button" id="pw-toggle" aria-label="Tampilkan password" aria-pressed="false">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <p class="caps" id="caps" hidden>Caps Lock sedang aktif.</p>
                </div>
                <label class="remember"><input type="checkbox" name="remember"> Ingat saya di perangkat ini</label>
                <button type="submit" class="btn btn--ink" style="min-height:50px;width:100%"><span class="btn__label">Masuk</span></button>
            </form>

            <div class="login__foot">
                <span>&copy; {{ date('Y') }} PT Main Epic Global</span>
                <a href="{{ route('home') }}">Kembali ke website</a>
            </div>
        </div>
    </section>
</main>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.MEGLoom) MEGLoom(document.getElementById('loom'), { focusX: 0.55 });
        var pw = document.getElementById('password'), t = document.getElementById('pw-toggle'), caps = document.getElementById('caps');
        t.addEventListener('click', function () {
            var show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';
            t.setAttribute('aria-pressed', String(show));
            t.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            pw.focus();
        });
        pw.addEventListener('keyup', function (e) { caps.hidden = !(e.getModifierState && e.getModifierState('CapsLock')); });
        document.getElementById('login-form').addEventListener('submit', function () {
            var b = this.querySelector('button[type="submit"]');
            b.setAttribute('aria-busy', 'true'); b.querySelector('.btn__label').textContent = 'Memeriksa akun';
        });
    });
</script>
</body>
</html>
