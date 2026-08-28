<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['company_name'] ?? 'PT Main Epic Global' }}</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <meta name="description" content="{{ $settings['hero_subtitle'] ?? '' }}">

    {{-- Tailwind via CDN supaya tidak perlu proses build npm. Untuk production sebaiknya migrasi ke Vite. --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        outfit: ['Outfit', 'sans-serif'],
                        inter: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        // Warna PT Main Epic Global
                        'brand-navy': '#203e7a',
                        'brand-teal': '#59b0ba',
                        'brand-gold': '#d89319',
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">

    {{-- AOS (Animate On Scroll) untuk animasi reveal saat scroll --}}
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; }
        .font-outfit { font-family: 'Outfit', sans-serif; }

        @keyframes float-slow {
            0%, 100% { transform: translateY(2) translateX(2); }
            50% { transform: translateY(-20px) translateX(10px); }
        }
        @keyframes float-slower {
            0%, 100% { transform: translateY(4) translateX(4); }
            50% { transform: translateY(15px) translateX(-15px); }
        }
        .animate-float { animation: float-slow 8s ease-in-out infinite; }
        .animate-float-slower { animation: float-slower 11s ease-in-out infinite; }

        @keyframes pulse-soft {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: .75; transform: scale(1.08); }
        }
        .animate-pulse-soft { animation: pulse-soft 2.5s ease-in-out infinite; }

        .btn-lift { transition: transform .25s ease, box-shadow .25s ease; }
        .btn-lift:hover { transform: translateY(-3px); }

        .process-line { transform-origin: left center; transform: scaleX(0); transition: transform 1.2s ease; }
        .process-line.aos-animate { transform: scaleX(1); }

        .marquee-wrap { overflow: hidden; }
        .marquee-track { animation: marquee-scroll 28s linear infinite; }
        .marquee-wrap:hover .marquee-track { animation-play-state: paused; }
        @keyframes marquee-scroll {
            from { transform: translateX(0); }
            to { transform: translateX(-60%); }
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-float, .animate-float-slower, .animate-pulse-soft, .marquee-track { animation: none; }
            html { scroll-behavior: auto; }
        }
    </style>

    {{-- Lucide icons (dipakai lewat data-lucide="nama-icon"), setara lucide-react di desain aslinya --}}
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
</head>
<body class="min-h-screen bg-white text-slate-700 overflow-x-hidden selection:bg-brand-gold/30 selection:text-brand-navy">
    @yield('content')

    <script>
        lucide.createIcons();
        AOS.init({
            duration: 700,
            easing: 'ease-out-cubic',
            once: false,
            mirror: true,
            offset: 60,
        });

        (function () {
            var counters = document.querySelectorAll('.stat-counter');
            if (!counters.length) return;

            var animateCounter = function (el) {
                var target = parseInt(el.getAttribute('data-target'), 10) || 0;
                var suffix = el.getAttribute('data-suffix') || '';
                var duration = 1500;
                var startTime = null;

                var step = function (timestamp) {
                    if (!startTime) startTime = timestamp;
                    var progress = Math.min((timestamp - startTime) / duration, 1);
                    var eased = 1 - Math.pow(1 - progress, 3); // ease-out-cubic
                    var current = Math.floor(eased * target);
                    el.textContent = current + suffix;
                    if (progress < 1) {
                        requestAnimationFrame(step);
                    } else {
                        el.textContent = target + suffix;
                    }
                };
                requestAnimationFrame(step);
            };

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.4 });

                counters.forEach(function (el) { observer.observe(el); });
            } else {
                counters.forEach(function (el) { animateCounter(el); });
            }
        })();
    </script>
    
</body>
</html>
