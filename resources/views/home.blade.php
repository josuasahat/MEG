@extends('layouts.app')

@section('content')
<div x-data="{ mobileMenuOpen: false, isScrolled: false }"
     x-init="window.addEventListener('scroll', () => isScrolled = window.scrollY > 50)">

    {{-- Navbar --}}
    <nav :class="isScrolled ? 'bg-white/80 backdrop-blur-md border-slate-200 shadow-sm py-4' : 'bg-transparent py-6'"
         class="fixed w-full z-50 transition-all duration-300 border-b border-transparent">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group cursor-pointer">
                <div class="bg-rounded-lg p-1 ">
                    <img src="{{ asset('storage/logo.png') }}" alt="{{ $settings['company_name'] ?? 'PT Main Epic Global' }}" class="h-20 w-auto">
                </div>
                <span class="font-outfit font-bold text-lg tracking-wide text-brand-navy hidden sm:inline">
                    {{ $settings['company_name'] ?? 'PT Main Epic Global' }}
                </span>
            </a>

            <div class="hidden md:flex items-center gap-8 font-medium text-sm text-slate-600">
                <a href="#about" class="hover:text-brand-teal transition-colors">Tentang</a>
                <a href="#services" class="hover:text-brand-teal transition-colors">Layanan</a>
                <a href="#portfolio" class="hover:text-brand-teal transition-colors">Portofolio</a>
                <a href="#contact" class="hover:text-brand-teal transition-colors">Kontak</a>
                <a href="#contact" class="btn-lift px-5 py-2.5 rounded-full bg-brand-navy hover:bg-brand-teal text-white transition-all">
                    Mulai Proyek
                </a>
            </div>

            <button class="md:hidden text-brand-navy" @click="mobileMenuOpen = !mobileMenuOpen">
                <i data-lucide="menu" x-show="!mobileMenuOpen"></i>
                <i data-lucide="x" x-show="mobileMenuOpen" x-cloak></i>
            </button>
        </div>

        <div x-show="mobileMenuOpen" x-cloak class="absolute top-full left-0 w-full bg-white border-b border-slate-200 shadow-md py-4 px-6 flex flex-col gap-4 md:hidden">
            <a href="#about" class="text-lg py-2 text-slate-700 hover:text-brand-teal " @click="mobileMenuOpen = false">Tentang</a>
            <a href="#services" class="text-lg py-2 text-slate-700 hover:text-brand-teal" @click="mobileMenuOpen = false">Layanan</a>
            <a href="#portfolio" class="text-lg py-2 text-slate-700 hover:text-brand-teal" @click="mobileMenuOpen = false">Portofolio</a>
            <a href="#contact" class="text-lg py-2 text-slate-700 hover:text-brand-teal" @click="mobileMenuOpen = false">Kontak</a>
        </div>
    </nav>

    {{-- 1. Hero / Cover --}}
<section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden flex items-center min-h-screen bg-gradient-to-b from-white to-slate-50">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-brand-navy/100 rounded-full blur-[120px] pointer-events-none animate-float"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-gold/100 rounded-full blur-[100px] pointer-events-none animate-float-slower"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 w-full">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="max-w-3xl">
                <div data-aos="fade-down" class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-gold/10 border border-brand-gold/30 text-brand-navy text-sm font-medium mb-6">
                    <i data-lucide="zap" class="w-4 h-4 text-brand-gold animate-pulse-soft"></i>
                    <span>{{ $settings['hero_badge'] ?? 'Software House Terdepan di Indonesia' }}</span>
                </div>

                <h1 data-aos="fade-up" data-aos-delay="100" class="font-outfit text-5xl lg:text-7xl font-bold text-brand-navy leading-[1.1] mb-6">
                    {{ $settings['hero_title_line1'] ?? 'Membangun Masa Depan' }} <br class="hidden md:block">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-teal to-brand-gold">{{ $settings['hero_title_line2'] ?? 'Digital Anda' }}</span>
                </h1>

                @if (!empty($settings['company_tagline']))
                    <p data-aos="fade-up" data-aos-delay="150" class="text-brand-teal font-outfit font-medium text-lg mb-4">{{ $settings['company_tagline'] }}</p>
                @endif

                <p data-aos="fade-up" data-aos-delay="200" class="text-lg lg:text-xl text-slate-600 mb-10 max-w-2xl leading-relaxed">
                    {{ $settings['hero_subtitle'] ?? '' }}
                </p>

                <div data-aos="fade-up" data-aos-delay="300" class="flex flex-wrap gap-4">
                    <a href="#portfolio" class="btn-lift px-8 py-4 rounded-full bg-brand-gold hover:bg-brand-navy text-white font-semibold transition-all flex items-center gap-2 shadow-lg shadow-brand-gold/20">
                        Lihat Portofolio <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </a>
                    <a href="#contact" class="btn-lift px-8 py-4 rounded-full bg-white hover:bg-slate-50 border border-slate-200 text-brand-navy font-medium transition-all shadow-sm">
                        Konsultasi Gratis
                    </a>
                </div>
            </div>

            @if (!empty($settings['hero_image']))
                <div class="hidden lg:block relative"
                     style="perspective: 1500px;"
                     x-data="{
                        rx: 0, ry: 0,
                        handleMove(e) {
                            const r = $refs.tiltCard.getBoundingClientRect();
                            const px = (e.clientX - r.left) / r.width - 0.5;
                            const py = (e.clientY - r.top) / r.height - 0.5;
                            this.ry = px * 14;
                            this.rx = py * -14;
                        },
                        reset() { this.rx = 0; this.ry = 0; }
                     }"
                     @mousemove="handleMove"
                     @mouseleave="reset">

                    {{-- glow di belakang, ikut miring dikit --}}
                    <div class="absolute -inset-6 bg-gradient-to-tr from-brand-teal/25 to-brand-gold/25 rounded-[2.5rem] blur-3xl animate-float-slower"></div>

                    {{-- wrapper yang di-tilt pakai transform 3D --}}
                    <div x-ref="tiltCard"
                         data-aos="fade-left" data-aos-delay="0"
                         class="relative transition-transform duration-150 ease-out"
                         style="transform-style: preserve-3d;"
                         :style="`transform: rotateX(${rx}deg) rotateY(${ry}deg)`">

                        {{-- kartu bayangan berlapis di belakang --}}
                        <div class="absolute -top-6 -right-6 w-full h-full rounded-[2rem] bg-brand-navy/95 border border-brand-teal/10" style="transform: translateZ(-90px);"></div>
                        <div class="absolute -top-3 -right-3 w-full h-full rounded-[2rem] bg-brand-gold border border-slate-200 shadow-xl" style="transform: translateZ(-20px);"></div>

                        {{-- frame "browser" biar keliatan kayak produk digital --}}
                        <div class="relative z-10 rounded-[2rem] overflow-hidden border border-slate-200 shadow-2xl shadow-brand-teal/30 bg-white" style="transform: translateZ(0px);">
                            <div class="flex items-center gap-1.5 px-4 py-3 bg-slate-100 border-b border-slate-200">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-green-400"></span>
                                <div class="ml-3 flex-1 bg-white rounded-full h-5 flex items-center px-3 text-[10px] text-slate-400">
                                    {{ $settings['contact_website'] ? preg_replace('#^https?://#', '', $settings['contact_website']) : 'mainepicglobal.com' }}
                                </div>
                            </div>
                            <img src="{{ Str::startsWith($settings['hero_image'], ['http://', 'https://']) ? $settings['hero_image'] : asset('storage/' . $settings['hero_image']) }}"
                                 alt="{{ $settings['company_name'] ?? 'PT Main Epic Global' }}"
                                 class="w-full object-cover" style="max-height:920px;">
                        </div>

                        {{-- floating card kiri bawah, melayang di depan (translateZ positif) --}}
                        <div data-aos="fade-up" data-aos-delay="10"
                             class="absolute -bottom-8 -left-8 z-20 bg-white rounded-2xl shadow-xl p-4 flex items-center gap-3 border border-slate-100 animate-float-slower"
                             style="transform: translateZ(60px);">
                            <div class="w-10 h-10 rounded-full bg-brand-teal/10 flex items-center justify-center">
                                <i data-lucide="check-circle-2" class="w-14 h-14 text-brand-teal font-bold"></i>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-brand-navy">{{ $settings['stat_projects'] ?? '50+' }} Proyek</div>
                                <div class="text-xs text-slate-00 font-semibold">Diselesaikan tepat waktu</div>
                            </div>
                        </div>

                

                        {{-- mini stat card tambahan, kanan tengah --}}
                        <div data-aos="fade-left" data-aos-delay="750"
                             class="absolute top-1/2 -right-10 -translate-y-1/2 z-20 bg-white rounded-2xl shadow-xl px-4 py-3 border border-slate-100 animate-float-slower"
                             style="transform: translateZ(50px) translateY(-50%);">
                            <div class="flex items-center gap-2">
                                <i data-lucide="trending-up" class="w-14 h-14 text-brand-gold"></i>
                                <div class="text-xs">
                                    <div class="font-bold text-brand-navy">{{ $settings['stat_satisfaction'] ?? '98%' }}</div>
                                    <div class="text-slate-00 font-semibold">Kepuasan Klien</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

   {{-- 2 & 3. Tentang + Visi Misi + Nilai --}}
    <section id="about" class="py-28 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative border-t border-slate-200 overflow-hidden">
    {{-- Decorative background --}}
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[900px] h-[900px] bg-brand-gold/80 rounded-full blur-[140px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-brand-teal/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">

        {{-- Section header --}}
        <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-gold/10 border border-brand-gold/30 text-brand-navy text-xs font-semibold tracking-wider uppercase mb-4">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-brand-gold"></i>
                Tentang Kami
            </span>
            <h2 class="font-outfit text-3xl md:text-5xl font-bold text-brand-navy leading-tight">
                {{ $settings['company_name'] ?? 'Kami' }}
            </h2>
            @if (!empty($settings['business_field']))
                <div class="inline-flex items-center gap-2 mt-4 px-4 py-1.5 rounded-full bg-brand-teal/10 border border-brand-teal/30 text-brand-navy text-sm font-medium">
                    <i data-lucide="briefcase" class="w-4 h-4 text-brand-teal"></i>
                    <span>{{ $settings['business_field'] }}</span>
                </div>
            @endif
        </div>

        <div class="grid lg:grid-cols-5 gap-10 items-start">

            {{-- Left: Deskripsi + Visi + Misi --}}
            <div class="lg:col-span-3 space-y-8" data-aos="fade-right">

                <div class="space-y-4 text-slate-600 leading-relaxed text-[15px]">
                    <p>{{ $settings['about_paragraph_1'] ?? '' }}</p>
                    <p>{{ $settings['about_paragraph_2'] ?? '' }}</p>
                </div>

                {{-- Visi --}}
                <div data-aos="fade-up" data-aos-delay="100"
                     class="p-7 rounded-2xl bg-white border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden group hover:border-brand-gold/50 hover:shadow-[0_12px_40px_rgb(0,0,0,0.08)] hover:-translate-y-0.5 transition-all duration-300">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-gold/0 via-brand-gold to-brand-gold/0 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute -top-8 -right-8 w-32 h-32 bg-brand-gold/10 rounded-full blur-2xl"></div>
                    <div class="flex items-center gap-3 mb-3 relative">
                        <div class="w-12 h-12 shrink-0 rounded-xl bg-gradient-to-br from-brand-gold/20 to-brand-gold/5 flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6 ring-1 ring-brand-gold/20">
                            <i data-lucide="target" class="w-5 h-5 text-brand-gold"></i>
                        </div>
                        <h3 class="font-outfit text-xl font-semibold text-brand-navy">Visi</h3>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed pl-15 relative">{{ $settings['vision_text'] ?? '' }}</p>
                </div>

                {{-- Misi --}}
                @php
                    $missionItems = collect(preg_split('/\d+\.\s+/', $settings['mission_text'] ?? '', -1, PREG_SPLIT_NO_EMPTY))
                        ->map(fn($item) => trim($item))
                        ->filter()
                        ->values();
                @endphp
                <div data-aos="fade-up" data-aos-delay="200"
                    class="p-7 rounded-2xl bg-white border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden group hover:border-brand-teal/50 hover:shadow-[0_12px_40px_rgb(0,0,0,0.08)] hover:-translate-y-0.5 transition-all duration-300">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-teal/0 via-brand-teal to-brand-teal/0 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute -top-8 -right-8 w-32 h-32 bg-brand-teal/10 rounded-full blur-2xl"></div>
                    <div class="flex items-center gap-3 mb-4 relative">
                        <div class="w-12 h-12 shrink-0 rounded-xl bg-gradient-to-br from-brand-teal/20 to-brand-teal/5 flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6 ring-1 ring-brand-teal/20">
                            <i data-lucide="lightbulb" class="w-5 h-5 text-brand-teal"></i>
                        </div>
                        <h3 class="font-outfit text-xl font-semibold text-brand-navy">Misi</h3>
                    </div>

                    @if ($missionItems->count() > 1)
                        <ol class="space-y-3 pl-15 relative">
                            @foreach ($missionItems as $idx => $item)
                                <li class="flex gap-3 text-sm text-slate-600 leading-relaxed">
                                    <span class="shrink-0 mt-0.5 w-5 h-5 rounded-full bg-brand-teal/10 text-brand-teal text-[11px] font-bold flex items-center justify-center ring-1 ring-brand-teal/20">{{ $idx + 1 }}</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="text-sm text-slate-600 leading-relaxed pl-15 relative">{{ $settings['mission_text'] ?? '' }}</p>
                    @endif
                </div>
            </div>

            {{-- Right: Nilai Perusahaan --}}
            <div data-aos="fade-left"
                 class="lg:col-span-2 bg-gradient-to-br from-brand-navy via-brand-navy to-[#0d2438] p-8 md:p-10 rounded-3xl border border-white/10 shadow-2xl shadow-brand-navy/30 relative overflow-hidden lg:sticky lg:top-28">
                {{-- Ambient glow --}}
                <div class="absolute -top-16 -right-16 w-56 h-56 bg-brand-gold/20 rounded-full blur-[100px]"></div>
                <div class="absolute -bottom-16 -left-16 w-56 h-56 bg-brand-teal/20 rounded-full blur-[100px]"></div>
                {{-- Subtle grid texture --}}
                <div class="absolute inset-0 opacity-[0.04] bg-[linear-gradient(to_right,#fff_1px,transparent_1px),linear-gradient(to_bottom,#fff_1px,transparent_1px)] bg-[size:24px_24px]"></div>

                <div class="relative">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-brand-gold text-[11px] font-semibold tracking-wider uppercase mb-4">
                        <i data-lucide="gem" class="w-3.5 h-3.5"></i>
                        Nilai Kami
                    </span>
                    <h3 class="font-outfit text-2xl md:text-3xl font-semibold text-white mb-8 leading-snug">
                        Nilai Perusahaan Kami
                    </h3>

                    <div class="space-y-5">
                        @forelse ($companyValues as $val)
                            <div data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}"
                                 class="flex gap-4 group p-4 rounded-2xl border border-white/0 hover:border-white/10 hover:bg-white/5 transition-all duration-300">
                                <div class="shrink-0 w-12 h-12 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center ring-1 ring-white/10 transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                                    <i data-lucide="{{ $val->icon ?: 'zap' }}"
                                       class="w-5 h-5 {{ $val->color === 'navy' ? 'text-white' : ($val->color === 'teal' ? 'text-brand-teal' : 'text-brand-gold') }}"></i>
                                </div>
                                <div>
                                    <h4 class="font-outfit text-lg font-medium text-white">{{ $val->title }}</h4>
                                    <p class="text-sm text-slate-300/90 mt-1 leading-relaxed">{{ $val->description }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-slate-300 text-sm">Belum ada nilai perusahaan yang ditambahkan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    {{-- 5. Layanan (dinamis dari DB) --}}
    <section id="services" class="py-24 relative bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="font-outfit text-3xl md:text-4xl font-bold text-brand-navy mb-4">Layanan & Solusi Kami</h2>
                <p class="text-slate-600">Dari konsep hingga peluncuran, kami menyediakan ekosistem layanan teknologi menyeluruh (end-to-end) untuk digitalisasi bisnis Anda.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($services as $service)
                    <div data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}" class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm hover:border-brand-gold/50 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                        <div class="w-14 h-14 rounded-2xl bg-brand-navy/10 flex items-center justify-center mb-6 group-hover:bg-brand-gold group-hover:text-white group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 text-brand-navy">
                            <i data-lucide="{{ $service->icon ?: 'monitor' }}" class="w-6 h-6"></i>
                        </div>
                        <h3 class="font-outfit text-xl font-semibold text-brand-navy mb-3">{{ $service->title }}</h3>
                        <p class="text-slate-600 text-sm mb-6 leading-relaxed">{{ $service->description }}</p>
                        @if (!empty($service->benefits))
                            <ul class="space-y-2">
                                @foreach ($service->benefits as $benefit)
                                    <li class="flex items-center gap-2 text-sm text-slate-600">
                                        <div class="w-1.5 h-1.5 rounded-full bg-brand-gold"></div>
                                        {{ $benefit }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @empty
                    <p class="text-slate-500 col-span-3 text-center">Belum ada layanan yang ditambahkan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 6 & 10. Keunggulan & Statistik --}}
    <section class="py-24 bg-gradient-to-b from-slate-50 to-white border-t border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="font-outfit text-3xl md:text-4xl font-bold text-brand-navy mb-6">Mengapa Memilih Kami?</h2>
                    <p class="text-slate-600 mb-8" data-aos="fade-up">
                        Kami bukan sekadar vendor, melainkan partner strategis teknologi Anda. Kami memadukan keahlian teknis mendalam dengan pemahaman bisnis untuk menghasilkan ROI maksimal.
                    </p>
                    <div class="space-y-6">
                        @forelse ($advantages as $item)
                            <div data-aos="fade-right" data-aos-delay="{{ $loop->index * 80 }}" class="flex gap-3">
                                <i data-lucide="check-circle-2" class="w-6 h-6 text-brand-teal shrink-0"></i>
                                <span class="text-slate-700">{{ $item->text }}</span>
                            </div>
                        @empty
                            <p class="text-slate-500 text-sm">Belum ada poin keunggulan yang ditambahkan.</p>
                        @endforelse
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    @php
                        $stats = [
                            ['label' => 'Proyek Selesai', 'value' => $settings['stat_projects'] ?? '0'],
                            ['label' => 'Klien Aktif', 'value' => $settings['stat_clients'] ?? '0'],
                            ['label' => 'Tahun Pengalaman', 'value' => $settings['stat_years'] ?? '0'],
                            ['label' => 'Kepuasan Klien', 'value' => $settings['stat_satisfaction'] ?? '0'],
                        ];
                    @endphp
                    @foreach ($stats as $stat)
                        @php
                            preg_match('/^(\d+)(.*)$/', trim($stat['value']), $m);
                            $numPart = $m[1] ?? null;
                            $suffixPart = $m[2] ?? '';
                        @endphp
                        <div data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}" class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm text-center flex flex-col justify-center items-center hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                            @if ($numPart !== null)
                                <div class="font-outfit text-4xl md:text-5xl font-bold text-brand-navy mb-2 stat-counter" data-target="{{ $numPart }}" data-suffix="{{ $suffixPart }}">0{{ $suffixPart }}</div>
                            @else
                                <div class="font-outfit text-4xl md:text-5xl font-bold text-brand-navy mb-2">{{ $stat['value'] }}</div>
                            @endif
                            <div class="text-slate-500 text-sm font-medium uppercase tracking-wider">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

           {{-- Sertifikat & Penghargaan --}}
     @if ($certifications->isNotEmpty())
    <div class="mt-20 pt-16 border-t border-slate-200">
        <div class="text-center max-w-xl mx-auto mb-12">
            
            <h3 data-aos="fade-up" data-aos-delay="50" class="font-outfit text-2xl md:text-3xl font-bold text-brand-navy mb-2">Sertifikat & Penghargaan</h3>
            <p data-aos="fade-up" data-aos-delay="100" class="text-slate-600">Pengakuan atas kualitas, standar, dan kredibilitas kerja kami dari berbagai lembaga dan penyelenggara.</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
            @foreach ($certifications as $cert)
                @php
                    $isAward = $cert->type === 'award';
                    $accent = $isAward ? 'brand-gold' : 'brand-teal';
                @endphp
                <div data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 80 }}"
                     class="group rounded-3xl overflow-hidden bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">

                    {{-- gambar full, konsisten kayak portfolio --}}
                    <div class="aspect-[4/3] overflow-hidden relative bg-slate-100">
                        @if ($cert->image_url)
                            <img src="{{ $cert->image_url }}" alt="{{ $cert->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-{{ $accent }}/5">
                                <i data-lucide="{{ $isAward ? 'trophy' : 'badge-check' }}" class="w-10 h-10 text-{{ $accent }}"></i>
                            </div>
                        @endif

                        {{-- badge tipe, melayang di atas gambar --}}
                        <div class="absolute top-3 left-3 z-10">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wide bg-white/90 backdrop-blur-sm
                                {{ $isAward ? 'text-brand-gold' : 'text-brand-teal' }}">
                                <i data-lucide="{{ $isAward ? 'trophy' : 'shield-check' }}" class="w-3 h-3"></i>
                                {{ $isAward ? 'Award' : 'Sertifikat' }}
                            </span>
                        </div>
                    </div>

                    <div class="p-5">
                        <h4 class="font-outfit text-sm font-semibold text-brand-navy leading-snug mb-1.5">
                            {{ $cert->name }}
                        </h4>
                        @if ($cert->issuer || $cert->year)
                            <p class="text-xs text-slate-500 flex items-center gap-1">
                                {{ collect([$cert->issuer, $cert->year])->filter()->implode(' · ') }}
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
        </div>
    </section>

    {{-- 8. Proses Kerja --}}
    <section class="py-24 relative overflow-hidden bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="font-outfit text-3xl md:text-4xl font-bold text-brand-navy mb-4">Proses Kerja Kami</h2>
                <p class="text-slate-600">Metodologi terstruktur yang menjamin kualitas, ketepatan waktu, dan kesesuaian dengan kebutuhan bisnis Anda.</p>
            </div>

            <div class="relative">
                <div data-aos="fade" class="process-line hidden md:block absolute left-0 w-full h-0.5 bg-gradient-to-r from-brand-navy via-brand-teal to-brand-gold" style="top:50%;margin-top:-1px;"></div>
                <div class="grid md:grid-cols-5 gap-8">
                    @foreach ([
                        ['title' => 'Discovery', 'desc' => 'Analisis kebutuhan & konsultasi', 'step' => '01'],
                        ['title' => 'Design', 'desc' => 'Wireframing & UI/UX Design', 'step' => '02'],
                        ['title' => 'Development', 'desc' => 'Coding & Integrasi Sistem', 'step' => '03'],
                        ['title' => 'Testing', 'desc' => 'QA, Security & UAT', 'step' => '04'],
                        ['title' => 'Launch', 'desc' => 'Deployment & Maintenance', 'step' => '05'],
                    ] as $step)
                        <div data-aos="zoom-in" data-aos-delay="{{ $loop->index * 120 }}" class="relative z-10 flex flex-col items-center text-center group">
                            <div class="w-16 h-16 rounded-full bg-white border-2 border-brand-navy shadow-sm flex items-center justify-center font-outfit text-xl font-bold text-brand-navy mb-6 transition-all duration-300 group-hover:bg-brand-navy group-hover:text-white group-hover:scale-110">
                                {{ $step['step'] }}
                            </div>
                            <h3 class="font-outfit text-lg font-semibold text-brand-navy mb-2">{{ $step['title'] }}</h3>
                            <p class="text-sm text-slate-600">{{ $step['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 9. Tim (dinamis dari DB) --}}
    <section class="py-24 bg-slate-50 relative border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="font-outfit text-3xl md:text-4xl font-bold text-brand-navy mb-4">Tim Kepemimpinan</h2>
                <p class="text-slate-600">Pakar teknologi dan bisnis yang mendedikasikan diri untuk kesuksesan digital Anda.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse ($team as $member)
                    <div data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}" class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm group hover:border-brand-gold/50 hover:shadow-md hover:-translate-y-1 transition-all duration-300 text-center">
                        <div class="w-24 h-24 mx-auto rounded-full overflow-hidden mb-4 border-2 border-slate-200 group-hover:border-brand-gold group-hover:scale-105 transition-all duration-300 bg-slate-100">
                            @if ($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <h3 class="font-outfit text-xl font-semibold text-brand-navy mb-1">{{ $member->name }}</h3>
                        <div class="text-brand-teal text-sm font-medium mb-3">{{ $member->role }}</div>
                        <p class="text-slate-600 text-sm">{{ $member->description }}</p>
                    </div>
                @empty
                    <p class="text-slate-500 col-span-3 text-center">Belum ada anggota tim yang ditambahkan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 7. Portofolio (dinamis dari DB) --}}
    <section id="portfolio" class="py-24 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12" data-aos="fade-up">
                <div class="max-w-2xl">
                    <h2 class="font-outfit text-3xl md:text-4xl font-bold text-brand-navy mb-4">Portofolio Pilihan</h2>
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-brand-teal/80 rounded-full blur-[120px] pointer-events-none animate-float"></div>

                    <p class="text-slate-600">Beberapa karya terbaik kami yang telah membantu klien memenangkan persaingan digital.</p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($portfolios as $project)
                    <div data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}" class="group rounded-3xl overflow-hidden bg-white border border-slate-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <div class="aspect-[4/3] overflow-hidden relative bg-slate-100">
                            @if ($project->image_url)
                                <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                            @endif
                        </div>
                        <div class="p-6">
                            <div class="text-xs font-medium text-brand-teal mb-2 uppercase tracking-wider">{{ $project->category }}</div>
                            <h3 class="font-outfit text-xl font-semibold text-brand-navy mb-1">{{ $project->title }}</h3>
                            @if ($project->client_name)
                                <p class="text-xs text-slate-500 mb-4">Klien: {{ $project->client_name }}</p>
                            @else
                                <div class="mb-4"></div>
                            @endif
                            @if (!empty($project->tags))
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($project->tags as $tag)
                                        <span class="px-3 py-1 rounded-full bg-slate-100 text-xs text-slate-600 border border-slate-200">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-slate-500 col-span-3 text-center">Belum ada portofolio yang ditambahkan.</p>
                @endforelse
            </div>
        </div>
    </section>

   {{-- Partner / Klien --}}
   @if ($partners->isNotEmpty())
    <section class="py-20 border-t border-slate-200 bg-slate-50 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12" data-aos="fade-up">
                <h2 class="font-outfit text-3xl md:text-4xl font-bold text-brand-gold mb-4">Partner & Klien Kami</h2>
                <p class="text-slate-600">Dipercaya oleh berbagai perusahaan lintas industri untuk mewujudkan transformasi digital mereka.</p>
            </div>
        </div>

        {{-- Logo bergerak otomatis (marquee), loop mulus tanpa henti dan tanpa terlihat reset --}}
        <div class="marquee-wrap relative w-full">
            <div class="pointer-events-none absolute inset-y-0 left-0 w-16 md:w-32 bg-gradient-to-r from-slate-50 to-transparent z-10"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 w-16 md:w-32 bg-gradient-to-l from-slate-50 to-transparent z-10"></div>

            <div class="marquee-track flex items-center gap-6 w-max">
                @foreach ($partners->concat($partners)->concat($partners) as $partner)
                    @php
                        $logoEl = '<img src="' . e($partner->logo_url) . '" alt="' . e($partner->name) . '" class="max-h-full max-w-full w-auto h-auto object-contain mx-auto transition-transform duration-300 group-hover:scale-110">';
                    @endphp
                    @if ($partner->website_url)
                        <a href="{{ $partner->website_url }}" target="_blank" rel="noopener" class="group shrink-0 w-44 h-24 bg-white border border-slate-200 hover:border-brand-gold/50 hover:shadow-lg hover:shadow-brand-teal/10 hover:-translate-y-1 rounded-2xl p-3 flex items-center justify-center transition-all">
                            @if ($partner->logo_url)
                                {!! $logoEl !!}
                            @else
                                <span class="text-slate-600 text-sm font-medium text-center">{{ $partner->name }}</span>
                            @endif
                        </a>
                    @else
                        <div class="group shrink-0 w-44 h-24 bg-white border border-slate-200 hover:border-brand-navy/50 hover:shadow-lg hover:shadow-brand-gold/100 hover:-translate-y-1 rounded-2xl p-3 flex items-center justify-center transition-all">
                            @if ($partner->logo_url)
                                {!! $logoEl !!}
                            @else
                                <span class="text-slate-600 text-sm font-medium text-center">{{ $partner->name }}</span>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endif

    {{-- 11. Kontak --}}
    <section id="contact" class="py-24 relative overflow-hidden bg-white">
        <div class="absolute inset-0 bg-brand-teal/5"></div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="bg-brand-navy rounded-[3rem] p-8 md:p-16 shadow-2xl overflow-hidden relative" data-aos="zoom-in">
                <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-brand-gold/10 rounded-full blur-[100px] pointer-events-none animate-float"></div>

                <div class="grid lg:grid-cols-2 gap-16">
                    <div data-aos="fade-right">
                        <h2 class="font-outfit text-3xl md:text-5xl font-bold text-white mb-6">Mari Bangun Sesuatu yang Luar Biasa Bersama.</h2>
                        <p class="text-slate-300 mb-10 max-w-md">
                            Punya ide proyek atau butuh konsultasi teknis? Hubungi kami sekarang dan tim kami akan segera merespons Anda.
                        </p>

                        <div class="space-y-6">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                                    <i data-lucide="map-pin" class="w-5 h-5 text-brand-gold"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-white mb-1">Kantor Pusat</h4>
                                    <p class="text-sm text-slate-300">{!! nl2br(e($settings['contact_address'] ?? '')) !!}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                                    <i data-lucide="mail" class="w-5 h-5 text-brand-gold"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-white mb-1">Email</h4>
                                    <a href="mailto:{{ $settings['contact_email'] ?? '' }}" class="text-sm text-slate-300 hover:text-brand-gold transition-colors">{{ $settings['contact_email'] ?? '' }}</a>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                                    <i data-lucide="phone" class="w-5 h-5 text-brand-gold"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-white mb-1">Telepon</h4>
                                    <a href="tel:{{ $settings['contact_phone'] ?? '' }}" class="text-sm text-slate-300 hover:text-brand-gold transition-colors">{{ $settings['contact_phone'] ?? '' }}</a>
                                </div>
                            </div>
                            @if (!empty($settings['contact_website']))
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                                        <i data-lucide="globe" class="w-5 h-5 text-brand-gold"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-white mb-1">Website</h4>
                                        <a href="{{ $settings['contact_website'] }}" target="_blank" rel="noopener" class="text-sm text-slate-300 hover:text-brand-gold transition-colors">{{ preg_replace('#^https?://#', '', $settings['contact_website']) }}</a>
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if (!empty($settings['contact_website']))
                            <div class="mt-8 inline-flex items-center gap-4 bg-white/10 border border-white/10 rounded-2xl p-4">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&margin=8&color=203e7a&bgcolor=ffffff&data={{ urlencode($settings['contact_website']) }}"
                                     alt="QR Code {{ $settings['company_name'] ?? 'PT Main Epic Global' }}"
                                     width="80" height="80" class="rounded-lg bg-white p-1">
                                <div>
                                    <p class="text-sm text-white font-medium mb-0.5">Scan untuk kunjungi website</p>
                                    <p class="text-xs text-slate-300">Arahkan kamera ponsel Anda ke QR code ini</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div data-aos="fade-left" class="bg-white p-8 rounded-3xl shadow-xl relative z-10">
                        @if (session('success'))
                            <div class="mb-4 p-4 rounded-xl bg-brand-teal/10 border border-brand-teal/30 text-brand-navy text-sm">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form class="space-y-4" method="POST" action="{{ route('contact.store') }}">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1.5">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-all" placeholder="John Doe">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1.5">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-all" placeholder="john@company.com">
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1.5">Kebutuhan Proyek</label>
                                <select name="service_needed" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-all appearance-none">
                                    <option value="">Pilih Layanan</option>
                                    <option value="web">Web Development</option>
                                    <option value="mobile">Mobile App</option>
                                    <option value="design">UI/UX Design</option>
                                    <option value="other">Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1.5">Pesan</label>
                                <textarea name="message" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition-all" placeholder="Ceritakan detail proyek Anda...">{{ old('message') }}</textarea>
                                @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <button type="submit" class="btn-lift w-full py-4 rounded-xl bg-brand-gold hover:bg-brand-navy text-white font-semibold transition-all mt-4 flex items-center justify-center gap-2">
                                Kirim Pesan <i data-lucide="message-square" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

   {{-- Footer --}}
    <footer class="bg-brand-gold pt-16 pb-8 ">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg- p-1.5">
                            <img src="{{ asset('storage/logo.png') }}" alt="{{ $settings['company_name'] ?? 'PT Main Epic Global' }}" class="h-24 w-auto">
                        </div>
                        <span class="font-outfit font-bold text-xl tracking-wide text-Black">{{ $settings['company_name'] ?? 'PT Main Epic Global' }}</span>
                    </div>
                    <p class="text-slate-900/70 text-sm max-w-sm mb-6">
                        Mitra teknologi terpercaya untuk mentransformasi ide menjadi solusi digital berkualitas tinggi yang mendorong pertumbuhan bisnis masa depan.
                    </p>
                    <div class="flex gap-4">
                        @php
                            $socials = [
                                'facebook' => $settings['social_facebook'] ?? '#',
                                'twitter' => $settings['social_twitter'] ?? '#',
                                'linkedin' => $settings['social_linkedin'] ?? '#',
                                'instagram' => $settings['social_instagram'] ?? '#',
                            ];
                            $socialIcons = [
                                'facebook' => '<path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>',
                                'twitter' => '<path d="M18.24 2.5h3.3l-7.2 8.23L23 21.5h-6.63l-5.2-6.8-5.94 6.8H1.9l7.7-8.8L1.3 2.5h6.8l4.7 6.22 5.44-6.22zm-1.16 17h1.83L6.98 4.4H5.02l12.06 15.1z"/>',
                                'linkedin' => '<path d="M4.98 3.5a2.5 2.5 0 11-.02 5.001A2.5 2.5 0 014.98 3.5zM3 9h4v12H3zM10 9h3.8v1.7h.05c.53-.95 1.83-1.95 3.77-1.95 4.03 0 4.78 2.55 4.78 5.86V21h-4v-5.6c0-1.34-.02-3.06-1.87-3.06-1.87 0-2.16 1.46-2.16 2.96V21h-4z"/>',
                                'instagram' => '<path d="M12 2c2.7 0 3.06.01 4.12.06 1.06.05 1.79.22 2.43.47.66.26 1.21.6 1.76 1.15.55.55.9 1.1 1.15 1.76.25.64.42 1.37.47 2.43C21.99 8.94 22 9.3 22 12s-.01 3.06-.06 4.12c-.05 1.06-.22 1.79-.47 2.43-.26.66-.6 1.21-1.15 1.76-.55.55-1.1.9-1.76 1.15-.64.25-1.37.42-2.43.47C15.06 21.99 14.7 22 12 22s-3.06-.01-4.12-.06c-1.06-.05-1.79-.22-2.43-.47a4.9 4.9 0 01-1.76-1.15 4.9 4.9 0 01-1.15-1.76c-.25-.64-.42-1.37-.47-2.43C2.01 15.06 2 14.7 2 12s.01-3.06.06-4.12c.05-1.06.22-1.79.47-2.43.26-.66.6-1.21 1.15-1.76A4.9 4.9 0 015.44 2.53c.64-.25 1.37-.42 2.43-.47C8.94 2.01 9.3 2 12 2zm0 1.8c-2.67 0-2.99.01-4.04.06-.87.04-1.34.18-1.65.3-.42.16-.71.35-1.02.66-.31.31-.5.6-.66 1.02-.12.31-.26.78-.3 1.65-.05 1.05-.06 1.37-.06 4.04s.01 2.99.06 4.04c.04.87.18 1.34.3 1.65.16.42.35.71.66 1.02.31.31.6.5 1.02.66.31.12.78.26 1.65.3 1.05.05 1.37.06 4.04.06s2.99-.01 4.04-.06c.87-.04 1.34-.18 1.65-.3.42-.16.71-.35 1.02-.66.31-.31.5-.6.66-1.02.12-.31.26-.78.3-1.65.05-1.05.06-1.37.06-4.04s-.01-2.99-.06-4.04c-.04-.87-.18-1.34-.3-1.65a2.7 2.7 0 00-.66-1.02 2.7 2.7 0 00-1.02-.66c-.31-.12-.78-.26-1.65-.3-1.05-.05-1.37-.06-4.04-.06zm0 3.5a4.7 4.7 0 110 9.4 4.7 4.7 0 010-9.4zm0 1.8a2.9 2.9 0 100 5.8 2.9 2.9 0 000-5.8zm5.9-1.98a1.1 1.1 0 11-2.2 0 1.1 1.1 0 012.2 0z"/>',
                            ];
                        @endphp
                        @foreach ($socials as $name => $url)
                            <a href="{{ $url }}" class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-slate-900 hover:bg-brand-navy hover:text-white transition-all">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    {!! $socialIcons[$name] !!}
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h4 class="font-outfit semi-bold text-white mb-6">Perusahaan</h4>
                    <ul class="space-y-3">
                        @foreach (['Tentang Kami', 'Layanan', 'Portofolio', 'Karir', 'Kontak'] as $item)
                            <li><a href="#" class="text-slate-900/90 text-sm font-medium hover:text-brand-navy transition-colors">{{ $item }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h4 class="font-outfit semi-bold text-white mb-6">Legal</h4>
                    <ul class="space-y-3">
                        @foreach (['Syarat & Ketentuan', 'Kebijakan Privasi', 'SLA', 'Disclaimer'] as $item)
                            <li><a href="#" class="text-slate-900/70 text-sm font-medium hover:text-brand-navy transition-colors">{{ $item }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-white/20 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-slate-900/70 text-sm">&copy; {{ date('Y') }} {{ $settings['company_name'] ?? 'PT Main Epic Global' }}. All rights reserved.</p>
                <div class="flex items-center gap-2 text-slate-900/70 text-sm">
                    <i data-lucide="globe" class="w-4 h-4"></i>
                    <span class="font-bold">Indonesia</span>
                </div>
            </div>
        </div>
    </footer>

{{-- Alpine.js untuk interaktivitas ringan (menu mobile, dsb) --}}
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
