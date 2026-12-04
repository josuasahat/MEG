@extends('layouts.app')

@php
    $companyName = $settings['company_name'] ?? 'PT Main Epic Global';
    $logoUrl = asset('storage/logo.png');
    $monogram = collect(preg_split('/\s+/', trim(preg_replace('/^PT\.?\s+/i', '', $companyName))))
        ->filter()->take(3)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $website = $settings['contact_website'] ?? '';
    $websiteLabel = $website ? preg_replace('#^https?://#', '', rtrim($website, '/')) : '';
    $heroImage = !empty($settings['hero_image'])
        ? (Str::startsWith($settings['hero_image'], ['http://', 'https://']) ? $settings['hero_image'] : asset('storage/' . $settings['hero_image']))
        : null;
    $addressLines = preg_split('/\r?\n/', trim($settings['contact_address'] ?? ''));
    $city = trim(end($addressLines) ?: 'Indonesia');

    $missionItems = collect(preg_split('/\d+\.\s+/', $settings['mission_text'] ?? '', -1, PREG_SPLIT_NO_EMPTY))
        ->map(fn ($item) => trim($item))->filter()->values();

    $stats = [
        ['label' => 'Proyek selesai', 'value' => $settings['stat_projects'] ?? ''],
        ['label' => 'Klien aktif', 'value' => $settings['stat_clients'] ?? ''],
        ['label' => 'Tahun pengalaman', 'value' => $settings['stat_years'] ?? ''],
        ['label' => 'Kepuasan klien', 'value' => $settings['stat_satisfaction'] ?? ''],
    ];
    $stats = array_values(array_filter($stats, fn ($s) => trim($s['value']) !== ''));

    $steps = [
        ['title' => 'Discovery', 'desc' => 'Kami mendengar kebutuhan bisnis Anda, menganalisis masalah, lalu menyepakati ruang lingkup.'],
        ['title' => 'Design', 'desc' => 'Wireframe dan desain UI/UX yang bisa Anda klik dan uji sebelum satu baris kode ditulis.'],
        ['title' => 'Development', 'desc' => 'Coding dan integrasi sistem dalam sprint pendek, dengan demo rutin di setiap akhir sprint.'],
        ['title' => 'Testing', 'desc' => 'QA, uji keamanan, dan UAT bersama tim Anda agar rilis berjalan tanpa kejutan.'],
        ['title' => 'Launch', 'desc' => 'Deployment ke produksi, pelatihan pengguna, lalu pemeliharaan berkelanjutan.'],
    ];

    $categories = $portfolios->pluck('category')->filter()->countBy();

    $socialIcons = [
        'facebook' => ['label' => 'Facebook', 'path' => '<path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>'],
        'twitter' => ['label' => 'X (Twitter)', 'path' => '<path d="M18.24 2.5h3.3l-7.2 8.23L23 21.5h-6.63l-5.2-6.8-5.94 6.8H1.9l7.7-8.8L1.3 2.5h6.8l4.7 6.22 5.44-6.22zm-1.16 17h1.83L6.98 4.4H5.02l12.06 15.1z"/>'],
        'linkedin' => ['label' => 'LinkedIn', 'path' => '<path d="M4.98 3.5a2.5 2.5 0 11-.02 5.001A2.5 2.5 0 014.98 3.5zM3 9h4v12H3zM10 9h3.8v1.7h.05c.53-.95 1.83-1.95 3.77-1.95 4.03 0 4.78 2.55 4.78 5.86V21h-4v-5.6c0-1.34-.02-3.06-1.87-3.06-1.87 0-2.16 1.46-2.16 2.96V21h-4z"/>'],
        'instagram' => ['label' => 'Instagram', 'path' => '<path d="M12 2.2c3.2 0 3.6 0 4.8.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-3.3-.1-4.8-1.7-4.9-4.9C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.8C2.4 3.9 3.9 2.4 7.2 2.3c1.2-.1 1.6-.1 4.8-.1zm0 4.7a5.1 5.1 0 100 10.2 5.1 5.1 0 000-10.2zm0 8.4a3.3 3.3 0 110-6.6 3.3 3.3 0 010 6.6zm5.3-9.8a1.2 1.2 0 100 2.4 1.2 1.2 0 000-2.4z"/>'],
    ];
    $socials = collect($socialIcons)
        ->map(fn ($meta, $key) => $meta + ['url' => trim($settings['social_' . $key] ?? '')])
        ->filter(fn ($s) => $s['url'] !== '' && $s['url'] !== '#');

    $navItems = [
        ['href' => '#about', 'label' => 'Tentang'],
        ['href' => '#services', 'label' => 'Layanan'],
        ['href' => '#process', 'label' => 'Proses'],
        ['href' => '#portfolio', 'label' => 'Portofolio'],
        ['href' => '#team', 'label' => 'Tim'],
    ];
@endphp

@section('content')
<div class="progress" aria-hidden="true"></div>

{{-- ============ Navigasi ============ --}}
<header class="nav">
    <div class="wrap nav__in">
        <a href="{{ route('home') }}" class="brand" aria-label="{{ $companyName }}, kembali ke atas">
            <img class="brand__logo" src="{{ $logoUrl }}" alt="" onerror="this.replaceWith(Object.assign(document.createElement('span'),{className:'brand__mark',textContent:'{{ $monogram }}'}))">
            <span class="brand__name">{{ $companyName }}</span>
        </a>
        <nav aria-label="Navigasi utama">
            <ul class="nav__links">
                @foreach ($navItems as $item)
                    <li><a href="{{ $item['href'] }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>
        <a href="#contact" class="btn nav__cta">Konsultasi proyek</a>
        <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="menu" aria-label="Buka menu"><span></span></button>
    </div>
</header>

<div class="menu" id="menu">
    <ul>
        @foreach ($navItems as $item)
            <li><a class="menu__link" href="{{ $item['href'] }}">{{ $item['label'] }} <i data-lucide="arrow-down-right" aria-hidden="true"></i></a></li>
        @endforeach
        <li><a class="menu__link" href="#contact">Kontak <i data-lucide="arrow-down-right" aria-hidden="true"></i></a></li>
    </ul>
    @if (!empty($settings['contact_email']))
        <a href="mailto:{{ $settings['contact_email'] }}" class="btn">Email kami</a>
    @endif
</div>

<main id="main">

{{-- ============ Hero: tenunan interaktif ============ --}}
<section class="hero" aria-labelledby="hero-title">
    <canvas class="hero__loom" aria-hidden="true"></canvas>
    <div class="hero__shade" aria-hidden="true"></div>

    <div class="wrap hero__body {{ $heroImage ? '' : 'hero__body--solo' }}">
        <div>
            @if (!empty($settings['hero_badge']))
                <p class="hero__badge hero__fade"><i aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 4 12l8 10 8-10z"/></svg></i>{{ $settings['hero_badge'] }}</p>
            @endif

            <h1 id="hero-title" class="display hero__title">
                <span class="line">{{ $settings['hero_title_line1'] ?? 'Membangun Masa Depan' }}</span>
                @if (!empty($settings['hero_title_line2']))
                    <span class="line">{{ $settings['hero_title_line2'] }}</span>
                @endif
            </h1>

            <div class="hero__fade">
                @if (!empty($settings['company_tagline']))
                    <p class="hero__tagline">{{ $settings['company_tagline'] }}</p>
                @endif
                @if (!empty($settings['hero_subtitle']))
                    <p class="hero__sub">{{ $settings['hero_subtitle'] }}</p>
                @endif

                <div class="hero__actions">
                    <a href="#portfolio" class="btn">Lihat portofolio</a>
                    <a href="#contact" class="btn btn--ghost">Konsultasi gratis</a>
                </div>
                <p class="hero__hint"><i data-lucide="mouse-pointer-2" aria-hidden="true"></i> Gerakkan kursor di atas tenunan untuk menyibak benangnya.</p>
            </div>
        </div>

        @if ($heroImage)
            <div class="hero__frame hero__fade">
                <div class="hero__frame-card">
                    <img src="{{ $heroImage }}" alt="Karya {{ $companyName }}">
                </div>
            </div>
        @endif
    </div>

    <div class="wrap hero__base hero__fade">
        <span><i data-lucide="map-pin" aria-hidden="true" style="width:16px;height:16px;vertical-align:-3px"></i> {{ $city }}</span>
        <a href="#about">Kenali kami lebih dekat <i data-lucide="arrow-down" aria-hidden="true"></i></a>
    </div>
</section>
<div class="band" aria-hidden="true"></div>

{{-- ============ Tentang, visi, misi, nilai ============ --}}
<section id="about" class="section section--paper" aria-labelledby="about-title">
    <div class="wrap">
        <div class="about">
            <div>
                <h2 id="about-title" class="h2">Tentang {{ $companyName }}</h2>
                @if (!empty($settings['business_field']))
                    <p class="about__field"><i data-lucide="briefcase" aria-hidden="true"></i>{{ $settings['business_field'] }}</p>
                @endif
                <div class="about__text">
                    @if (!empty($settings['about_paragraph_1']))<p>{{ $settings['about_paragraph_1'] }}</p>@endif
                    @if (!empty($settings['about_paragraph_2']))<p>{{ $settings['about_paragraph_2'] }}</p>@endif
                </div>
            </div>

            <div>
                @if (!empty($settings['vision_text']))
                    <figure class="vision" style="margin:0">
                        <p class="vision__label">Visi kami</p>
                        <blockquote class="vision__text" style="margin:0">{{ $settings['vision_text'] }}</blockquote>
                    </figure>
                @endif

                @if (!empty($settings['mission_text']))
                    <div class="mission">
                        <h3 class="mission__label">Misi kami</h3>
                        @if ($missionItems->count() > 1)
                            <ol>
                                @foreach ($missionItems as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ol>
                        @else
                            <p>{{ $settings['mission_text'] }}</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        @if ($companyValues->isNotEmpty())
            <h3 class="sr-only">Nilai perusahaan</h3>
            <ul class="values" role="list" style="list-style:none;padding:0;margin-bottom:0">
                @foreach ($companyValues as $val)
                    @php $tone = in_array($val->color, ['gold', 'teal', 'navy']) ? $val->color : 'gold'; @endphp
                    <li class="value value--{{ $tone }}">
                        <div class="value__icon"><i data-lucide="{{ $val->icon ?: 'sparkles' }}" aria-hidden="true"></i></div>
                        <h4 class="h3" style="font-size:1.2rem">{{ $val->title }}</h4>
                        <p>{{ $val->description }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>

{{-- ============ Layanan ============ --}}
<section id="services" class="section" aria-labelledby="services-title">
    <div class="wrap">
        <div class="section-head">
            <h2 id="services-title" class="h2">Layanan dari ide sampai rilis</h2>
            <p class="lead">Satu tim untuk seluruh siklus produk digital Anda. Pilih layanan untuk melihat apa saja yang kami kerjakan.</p>
        </div>

        @if ($services->isNotEmpty())
            <div class="svc-list">
                @foreach ($services as $service)
                    <div class="svc">
                        <button type="button" class="svc__tab" id="svc-tab-{{ $service->id }}"
                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="svc-panel-{{ $service->id }}">
                            <i class="svc__num" data-lucide="{{ $service->icon ?: 'monitor' }}" aria-hidden="true"></i>
                            <span>{{ $service->title }}</span>
                            <i class="svc__chev" data-lucide="chevron-right" aria-hidden="true"></i>
                        </button>
                        <div class="svc__panel" id="svc-panel-{{ $service->id }}" role="region" aria-labelledby="svc-tab-{{ $service->id }}" @unless($loop->first) hidden @endunless>
                            <div class="svc__icon"><i data-lucide="{{ $service->icon ?: 'monitor' }}" aria-hidden="true"></i></div>
                            <h3 class="h3">{{ $service->title }}</h3>
                            <p>{{ $service->description }}</p>
                            @if (!empty($service->benefits))
                                <ul class="svc__benefits">
                                    @foreach ($service->benefits as $benefit)
                                        <li>{{ $benefit }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            <a href="#contact" class="btn svc__cta" data-pick-service="{{ $service->title }}">Diskusikan layanan ini</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="empty">Layanan sedang kami siapkan. Hubungi kami untuk diskusi kebutuhan Anda.</p>
        @endif
    </div>
</section>

{{-- ============ Mengapa kami + statistik + sertifikat ============ --}}
<section id="why" class="section section--paper" aria-labelledby="why-title">
    <div class="wrap">
        <div class="why">
            <div>
                <h2 id="why-title" class="h2">Mengapa memilih kami?</h2>
                <p class="lead">Kami bukan sekadar vendor, melainkan partner teknologi Anda. Keahlian teknis kami selalu diukur dari dampaknya pada bisnis Anda.</p>
                @if ($advantages->isNotEmpty())
                    <ul class="checks">
                        @foreach ($advantages as $item)
                            <li><i data-lucide="check" aria-hidden="true"></i><span>{{ $item->text }}</span></li>
                        @endforeach
                    </ul>
                @endif
            </div>

            @if (count($stats))
                <dl class="stats" style="margin:0">
                    @foreach ($stats as $stat)
                        @php
                            preg_match('/^(\d+)(.*)$/u', trim($stat['value']), $m);
                            $numPart = $m[1] ?? null;
                            $suffixPart = $m[2] ?? '';
                        @endphp
                        <div class="stat">
                            <dt class="stat__label">{{ $stat['label'] }}</dt>
                            <dd class="stat__num" style="margin:0" @if ($numPart !== null) data-count="{{ $numPart }}" data-suffix="{{ $suffixPart }}" @endif>{{ $stat['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        </div>

        @if ($certifications->isNotEmpty())
            <div class="certs">
                <div class="certs__head">
                    <div>
                        <h3 class="h3">Sertifikat & penghargaan</h3>
                        <p>Pengakuan atas kualitas, standar, dan kredibilitas kerja kami. Pilih untuk melihat lebih jelas.</p>
                    </div>
                </div>
                <div class="cert-grid">
                    @foreach ($certifications as $cert)
                        @php
                            $isAward = $cert->type === 'award';
                            $certMeta = collect([$cert->issuer, $cert->year])->filter()->implode(', ');
                        @endphp
                        <button type="button" class="cert {{ $isAward ? 'cert--award' : '' }}"
                                data-cert="{{ json_encode(['name' => $cert->name, 'type' => $isAward ? 'Penghargaan' : 'Sertifikat', 'meta' => $certMeta, 'image' => $cert->image_url]) }}">
                            <span class="cert__img">
                                @if ($cert->image_url)
                                    <img src="{{ $cert->image_url }}" alt="" loading="lazy">
                                @else
                                    <i data-lucide="{{ $isAward ? 'trophy' : 'badge-check' }}" aria-hidden="true"></i>
                                @endif
                            </span>
                            <span class="cert__body">
                                <span class="cert__type"><i data-lucide="{{ $isAward ? 'trophy' : 'shield-check' }}" aria-hidden="true"></i>{{ $isAward ? 'Penghargaan' : 'Sertifikat' }}</span>
                                <span class="cert__name">{{ $cert->name }}</span>
                                @if ($certMeta)<span class="cert__meta">{{ $certMeta }}</span>@endif
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ============ Proses kerja ============ --}}
<section id="process" class="section section--ink" aria-labelledby="process-title">
    <div class="wrap">
        <div class="section-head">
            <h2 id="process-title" class="h2">Lima tahap, satu benang merah</h2>
            <p class="lead">Metodologi terstruktur yang menjaga kualitas, ketepatan waktu, dan kesesuaian dengan kebutuhan bisnis Anda.</p>
        </div>
        <ol class="process">
            <li class="process__thread" aria-hidden="true"></li>
            @foreach ($steps as $step)
                <li class="step">
                    <span class="step__dot">{{ $loop->iteration }}</span>
                    <h3 class="h3">{{ $step['title'] }}</h3>
                    <p>{{ $step['desc'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ============ Portofolio ============ --}}
<section id="portfolio" class="section" aria-labelledby="portfolio-title">
    <div class="wrap">
        <div class="section-head">
            <h2 id="portfolio-title" class="h2">Karya yang sudah berjalan</h2>
            <p class="lead">Beberapa produk yang kami bangun bersama klien. Pilih sebuah proyek untuk membaca ceritanya.</p>
        </div>

        @if ($categories->count() > 1)
            <div class="filters" role="group" aria-label="Saring berdasarkan kategori">
                <button type="button" class="chip" data-filter="*" aria-pressed="true">Semua<span class="chip__count">{{ $portfolios->count() }}</span></button>
                @foreach ($categories as $cat => $n)
                    <button type="button" class="chip" data-filter="{{ $cat }}" aria-pressed="false">{{ $cat }}<span class="chip__count">{{ $n }}</span></button>
                @endforeach
            </div>
            <p id="works-status" class="sr-only" aria-live="polite"></p>
        @endif

        <ul class="works" role="list" style="list-style:none;padding:0;margin:0">
            @forelse ($portfolios as $project)
                <li class="work" data-cat="{{ $project->category }}" style="view-transition-name: work-{{ $project->id }}">
                    <button type="button" class="work__btn"
                            data-work="{{ json_encode([
                                'title' => $project->title,
                                'category' => $project->category,
                                'client' => $project->client_name,
                                'description' => $project->description,
                                'tags' => $project->tags ?? [],
                                'image' => $project->image_url,
                                'url' => $project->project_url,
                            ]) }}">
                        <span class="work__img">
                            @if ($project->image_url)
                                <img src="{{ $project->image_url }}" alt="" loading="lazy">
                            @else
                                <span class="work__ph"><i data-lucide="layout-template" aria-hidden="true"></i></span>
                            @endif
                            <span class="work__open" aria-hidden="true"><i data-lucide="plus"></i></span>
                        </span>
                        <span class="work__meta">
                            @if ($project->category)<span class="work__cat">{{ $project->category }}</span>@endif
                            <span class="work__title">{{ $project->title }}</span>
                            @if ($project->client_name)<span class="work__client">untuk {{ $project->client_name }}</span>@endif
                        </span>
                    </button>
                    @if (!empty($project->tags))
                        <ul class="tags">
                            @foreach ($project->tags as $tag)
                                <li>{{ $tag }}</li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @empty
                <li class="works__empty empty">Portofolio sedang kami kurasi. Minta studi kasus lewat formulir kontak.</li>
            @endforelse
        </ul>
    </div>
</section>

{{-- ============ Tim ============ --}}
@if ($team->isNotEmpty())
<section id="team" class="section section--paper" aria-labelledby="team-title">
    <div class="wrap">
        <div class="section-head">
            <h2 id="team-title" class="h2">Orang-orang di balik kode</h2>
            <p class="lead">Pakar teknologi dan bisnis yang menjaga setiap proyek tetap tepat arah.</p>
        </div>
        <div class="team">
            @foreach ($team as $member)
                @php
                    $initials = collect(preg_split('/\s+/', trim($member->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                @endphp
                <figure class="member">
                    <div class="member__photo">
                        @if ($member->photo_url)
                            <img src="{{ $member->photo_url }}" alt="Foto {{ $member->name }}" loading="lazy">
                        @else
                            <span class="member__initials" aria-hidden="true">{{ $initials }}</span>
                        @endif
                    </div>
                    <figcaption>
                        <h3 class="h3">{{ $member->name }}</h3>
                        <div class="member__role">{{ $member->role }}</div>
                        @if ($member->description)<p>{{ $member->description }}</p>@endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ Partner & klien ============ --}}
@if ($partners->isNotEmpty())
@php
    // enough names per copy that one copy is always wider than the screen
    $repeat = max(1, (int) ceil(8 / $partners->count()));
    $rowA = collect(range(1, $repeat))->flatMap(fn () => $partners)->values();
    $half = intdiv($partners->count(), 2);
    $rowB = $rowA->slice($half)->concat($rowA->slice(0, $half))->reverse()->values();
    $realCount = $partners->count();
    $knot = '<svg class="ally__knot" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1.5 22.5 12 12 22.5 1.5 12Z" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 7.5 16.5 12 12 16.5 7.5 12Z" fill="currentColor"/></svg>';
@endphp
<section id="partners" class="allies" aria-labelledby="partners-title">
    <div class="wrap allies__head">
        <h2 id="partners-title" class="h2">Dipercaya oleh perusahaan lintas industri</h2>
        <p class="allies__hint" aria-hidden="true">
            <i data-lucide="move-horizontal"></i>
            <span class="allies__hint--mouse">Seret barisnya, arahkan kursor ke nama untuk melihat logo</span>
            <span class="allies__hint--touch">Geser barisnya, ketuk nama untuk melihat logo</span>
        </p>
    </div>

    @foreach (['a' => $rowA, 'b' => $rowB] as $rowKey => $items)
        <div class="allies__row allies__row--{{ $rowKey }}" @if ($rowKey === 'b') data-reverse aria-hidden="true" @endif>
            <div class="allies__track">
                @foreach ([false, true] as $isClone)
                    <ul class="allies__list" @if ($isClone) aria-hidden="true" @endif>
                        @foreach ($items as $i => $partner)
                            @php $silent = $rowKey === 'b' || $isClone || $i >= $realCount; @endphp
                            <li class="ally-item" @if ($silent && $rowKey === 'a' && !$isClone) aria-hidden="true" @endif>
                                @if ($partner->website_url)
                                    <a class="ally" href="{{ $partner->website_url }}" target="_blank" rel="noopener" draggable="false" @if ($silent) tabindex="-1" @endif
                                       data-name="{{ $partner->name }}" data-logo="{{ $partner->logo_url }}" data-url="{{ $partner->website_url }}">
                                        <span class="ally__name">{{ $partner->name }}</span>
                                    </a>
                                @else
                                    <span class="ally" data-name="{{ $partner->name }}" data-logo="{{ $partner->logo_url }}">
                                        <span class="ally__name">{{ $partner->name }}</span>
                                    </span>
                                @endif
                                {!! $knot !!}
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="allies__card" aria-hidden="true">
        <span class="allies__card-logo"></span>
        <strong class="allies__card-name"></strong>
        <a class="allies__card-link" href="#" target="_blank" rel="noopener" tabindex="-1" hidden>Kunjungi situs <i data-lucide="external-link"></i></a>
    </div>
</section>
@endif

{{-- ============ Kontak ============ --}}
<section id="contact" class="section section--ink" aria-labelledby="contact-title">
    <div class="wrap contact">
        <div>
            <h2 id="contact-title" class="h2">Mari bangun sesuatu yang luar biasa bersama</h2>
            <p class="lead">Punya ide proyek atau butuh konsultasi teknis? Ceritakan kebutuhan Anda dan tim kami akan membalas dalam satu hari kerja.</p>

            <ul class="channels">
                @if (!empty($settings['contact_email']))
                    <li class="channel">
                        <span class="channel__icon"><i data-lucide="mail" aria-hidden="true"></i></span>
                        <span><span class="channel__label">Email</span><br><a class="channel__value" href="mailto:{{ $settings['contact_email'] }}">{{ $settings['contact_email'] }}</a></span>
                        <button type="button" class="copy" data-copy="{{ $settings['contact_email'] }}" aria-label="Salin alamat email"><i data-lucide="copy" aria-hidden="true"></i><span class="copy__label">Salin</span></button>
                    </li>
                @endif
                @if (!empty($settings['contact_phone']))
                    <li class="channel">
                        <span class="channel__icon"><i data-lucide="phone" aria-hidden="true"></i></span>
                        <span><span class="channel__label">Telepon</span><br><a class="channel__value" href="tel:{{ preg_replace('/[^\d+]/', '', $settings['contact_phone']) }}">{{ $settings['contact_phone'] }}</a></span>
                        <button type="button" class="copy" data-copy="{{ $settings['contact_phone'] }}" aria-label="Salin nomor telepon"><i data-lucide="copy" aria-hidden="true"></i><span class="copy__label">Salin</span></button>
                    </li>
                @endif
                @if (!empty($settings['contact_address']))
                    <li class="channel">
                        <span class="channel__icon"><i data-lucide="map-pin" aria-hidden="true"></i></span>
                        <span><span class="channel__label">Kantor pusat</span><br><span class="channel__value">{!! nl2br(e($settings['contact_address'])) !!}</span></span>
                        <a class="copy" href="https://www.google.com/maps/search/?api=1&query={{ urlencode(str_replace("\n", ' ', $settings['contact_address'])) }}" target="_blank" rel="noopener"><i data-lucide="map" aria-hidden="true"></i><span class="copy__label">Peta</span></a>
                    </li>
                @endif
                @if ($website)
                    <li class="channel">
                        <span class="channel__icon"><i data-lucide="globe" aria-hidden="true"></i></span>
                        <span><span class="channel__label">Website</span><br><a class="channel__value" href="{{ $website }}" target="_blank" rel="noopener">{{ $websiteLabel }}</a></span>
                        <span></span>
                    </li>
                @endif
            </ul>

            @if ($website)
                <div class="qr">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&margin=4&color=0e1a36&bgcolor=ffffff&data={{ urlencode($website) }}"
                         alt="Kode QR menuju {{ $websiteLabel }}" width="76" height="76" loading="lazy">
                    <div><strong>Buka di ponsel</strong><span>Pindai kode ini dengan kamera untuk membuka website kami.</span></div>
                </div>
            @endif
        </div>

        <form id="contact-form" class="form" method="POST" action="{{ route('contact.store') }}#contact" novalidate>
            @csrf
            <p class="form__title">Ceritakan proyek Anda</p>

            @if (session('success'))
                <div class="notice" role="status" data-scroll-here><i data-lucide="check-circle-2" aria-hidden="true"></i><span>{{ session('success') }}</span></div>
            @elseif ($errors->any())
                <div class="notice" role="alert" data-scroll-here style="background:#fdf3f1;color:#8f2a17;border-color:#c2412d"><i data-lucide="alert-circle" aria-hidden="true"></i><span>Periksa kembali isian yang ditandai, lalu kirim ulang.</span></div>
            @endif

            <div class="form__grid">
                <div class="field">
                    <input id="f-name" class="field__input" type="text" name="name" value="{{ old('name') }}" placeholder="Nama Anda" autocomplete="name" required maxlength="255"
                           @error('name') aria-invalid="true" aria-describedby="e-name" @enderror>
                    <label class="field__label" for="f-name">Nama lengkap</label>
                    @error('name')<p class="field__error" id="e-name">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <input id="f-email" class="field__input" type="email" name="email" value="{{ old('email') }}" placeholder="nama@perusahaan.com" autocomplete="email" required maxlength="255"
                           @error('email') aria-invalid="true" aria-describedby="e-email" @enderror>
                    <label class="field__label" for="f-email">Email</label>
                    @error('email')<p class="field__error" id="e-email">{{ $message }}</p>@enderror
                </div>
                <div class="field full">
                    <select id="f-service" class="field__input" name="service_needed">
                        <option value="">Belum yakin, ingin konsultasi dulu</option>
                        @foreach ($services as $service)
                            <option value="{{ Str::limit($service->title, 100, '') }}" @selected(old('service_needed') === Str::limit($service->title, 100, ''))>{{ $service->title }}</option>
                        @endforeach
                        <option value="Lainnya" @selected(old('service_needed') === 'Lainnya')>Lainnya</option>
                    </select>
                    <label class="field__label" for="f-service">Kebutuhan proyek</label>
                </div>
                <div class="field full">
                    <textarea id="f-message" class="field__input" name="message" rows="5" placeholder="Apa yang ingin Anda bangun, untuk siapa, dan kapan targetnya?" required maxlength="5000"
                              @error('message') aria-invalid="true" aria-describedby="e-message" @enderror>{{ old('message') }}</textarea>
                    <label class="field__label" for="f-message">Pesan</label>
                    <span class="field__count" id="f-message-count" aria-hidden="true"></span>
                    @error('message')<p class="field__error" id="e-message">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="form__foot">
                <button type="submit" class="btn btn--ink btn--block"><span class="btn__label">Kirim pesan</span></button>
                <p class="form__note">Gratis dan tanpa komitmen. Data Anda hanya dipakai untuk membalas pesan ini.</p>
            </div>
        </form>
    </div>
</section>

</main>

{{-- ============ Footer ============ --}}
<div class="band" aria-hidden="true"></div>
<footer class="footer">
    <div class="wrap">
        <div class="footer__grid">
            <div class="footer__about">
                <a href="{{ route('home') }}" class="brand" aria-label="{{ $companyName }}">
                    <img class="brand__logo" src="{{ $logoUrl }}" alt="" onerror="this.replaceWith(Object.assign(document.createElement('span'),{className:'brand__mark',textContent:'{{ $monogram }}'}))">
                    <span class="brand__name">{{ $companyName }}</span>
                </a>
                <p>Mitra teknologi yang mengubah ide menjadi produk digital berkualitas, dari Indonesia untuk bisnis di mana saja.</p>
                @if ($socials->isNotEmpty())
                    <div class="socials">
                        @foreach ($socials as $s)
                            <a href="{{ $s['url'] }}" target="_blank" rel="noopener" aria-label="{{ $companyName }} di {{ $s['label'] }}">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">{!! $s['path'] !!}</svg>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
            <nav aria-label="Navigasi footer">
                <h2>Jelajahi</h2>
                <ul>
                    @foreach ($navItems as $item)
                        <li><a href="{{ $item['href'] }}">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div>
                <h2>Hubungi</h2>
                <ul>
                    @if (!empty($settings['contact_email']))<li><a href="mailto:{{ $settings['contact_email'] }}">{{ $settings['contact_email'] }}</a></li>@endif
                    @if (!empty($settings['contact_phone']))<li><a href="tel:{{ preg_replace('/[^\d+]/', '', $settings['contact_phone']) }}">{{ $settings['contact_phone'] }}</a></li>@endif
                    <li><a href="#contact">Formulir proyek</a></li>
                </ul>
            </div>
        </div>
        <div class="footer__base">
            <span>&copy; {{ date('Y') }} {{ $companyName }}. Hak cipta dilindungi.</span>
            <a href="#main" class="to-top">Kembali ke atas <i data-lucide="arrow-up" aria-hidden="true"></i></a>
        </div>
    </div>
</footer>

{{-- Dialog detail portofolio --}}
<dialog id="work-dialog" class="dialog" aria-labelledby="work-dialog-title">
    <button type="button" class="dialog__close" data-close aria-label="Tutup"><i data-lucide="x" aria-hidden="true"></i></button>
    <div class="dialog__media"><img data-w="img" alt=""></div>
    <div class="dialog__body">
        <div class="work__cat" data-w="cat"></div>
        <h2 class="h3" id="work-dialog-title" data-w="title"></h2>
        <p class="work__client" data-w="client"></p>
        <p data-w="desc"></p>
        <div class="dialog__row">
            <ul class="tags" data-w="tags" style="margin:0"></ul>
            <a class="btn" data-w="link" href="#" target="_blank" rel="noopener">Kunjungi proyek</a>
        </div>
    </div>
</dialog>

{{-- Dialog sertifikat --}}
<dialog id="cert-dialog" class="dialog dialog--cert" aria-labelledby="cert-dialog-title">
    <button type="button" class="dialog__close" data-close aria-label="Tutup"><i data-lucide="x" aria-hidden="true"></i></button>
    <div class="dialog__media"><img data-c="img" alt=""></div>
    <div class="dialog__body">
        <div class="cert__type" data-c="type"></div>
        <h2 class="h3" id="cert-dialog-title" data-c="name"></h2>
        <p data-c="meta" style="margin:.4rem 0 0"></p>
    </div>
</dialog>

<div class="toast" role="status" aria-live="polite"><i data-lucide="check-circle-2" aria-hidden="true"></i><span></span></div>
@endsection
