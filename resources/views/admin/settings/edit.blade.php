@extends('layouts.admin')

@section('title', 'Pengaturan konten')
@section('crumb', 'Situs')
@section('actions')
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn"><i data-lucide="external-link" aria-hidden="true"></i> Pratinjau website</a>
@endsection

@php
    $v = fn ($key) => old($key, $settings[$key] ?? '');
    $heroPreview = !empty($settings['hero_image'])
        ? (Str::startsWith($settings['hero_image'], ['http://', 'https://']) ? $settings['hero_image'] : asset('storage/' . $settings['hero_image']))
        : null;
    $sections = [
        'general' => ['icon' => 'building-2', 'label' => 'Umum'],
        'hero' => ['icon' => 'sparkles', 'label' => 'Hero'],
        'about' => ['icon' => 'book-open', 'label' => 'Tentang, visi, misi'],
        'stats' => ['icon' => 'bar-chart-3', 'label' => 'Pencapaian'],
        'contact' => ['icon' => 'phone', 'label' => 'Kontak'],
        'social' => ['icon' => 'share-2', 'label' => 'Media sosial'],
    ];
@endphp

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" data-track class="settings">
    @csrf
    @method('PUT')

    <nav aria-label="Bagian pengaturan">
        <ul class="toc">
            @foreach ($sections as $id => $s)
                <li><a href="#{{ $id }}"><i data-lucide="{{ $s['icon'] }}" aria-hidden="true"></i>{{ $s['label'] }}</a></li>
            @endforeach
        </ul>
    </nav>

    <div>
        <section class="panel" id="general" aria-labelledby="h-general">
            <div class="panel__head"><div><h2 id="h-general">Umum</h2><p>Identitas yang tampil di navigasi, judul tab, dan footer.</p></div></div>
            <div class="panel__body form-grid">
                <div class="field">
                    <label for="s-company_name">Nama perusahaan</label>
                    <input id="s-company_name" type="text" name="company_name" class="input" value="{{ $v('company_name') }}">
                </div>
                <div class="field">
                    <label for="s-company_tagline">Tagline <span class="opt">(opsional)</span></label>
                    <input id="s-company_tagline" type="text" name="company_tagline" class="input" value="{{ $v('company_tagline') }}" placeholder="contoh: Mitra transformasi digital Anda">
                    <p class="hint">Kalimat pendek di bawah judul hero, juga dipakai di judul tab browser.</p>
                </div>
            </div>
        </section>

        <section class="panel" id="hero" aria-labelledby="h-hero">
            <div class="panel__head"><div><h2 id="h-hero">Hero</h2><p>Layar pertama yang dilihat pengunjung, di atas latar tenun interaktif.</p></div></div>
            <div class="panel__body form-grid">
                <div class="field">
                    <label for="s-hero_badge">Label kecil di atas judul</label>
                    <input id="s-hero_badge" type="text" name="hero_badge" class="input" value="{{ $v('hero_badge') }}">
                </div>
                <div class="cols-2">
                    <div class="field">
                        <label for="s-hero_title_line1">Judul baris 1</label>
                        <input id="s-hero_title_line1" type="text" name="hero_title_line1" class="input" value="{{ $v('hero_title_line1') }}">
                    </div>
                    <div class="field">
                        <label for="s-hero_title_line2">Judul baris 2</label>
                        <input id="s-hero_title_line2" type="text" name="hero_title_line2" class="input" value="{{ $v('hero_title_line2') }}">
                    </div>
                </div>
                <p class="hint" style="margin-top:-.6rem">Judul tampil sangat besar. Usahakan total di bawah 5 kata agar tetap tegas di layar ponsel.</p>
                <div class="field">
                    <label for="s-hero_subtitle">Subjudul <span class="count" id="c-hero_subtitle"></span></label>
                    <textarea id="s-hero_subtitle" name="hero_subtitle" rows="2" class="input" data-count="c-hero_subtitle">{{ $v('hero_subtitle') }}</textarea>
                    <p class="hint">Juga dipakai sebagai deskripsi halaman di hasil pencarian Google.</p>
                </div>
                <x-admin.image file="hero_image_file" url="hero_image" :url-value="$settings['hero_image'] ?? ''" :current="$heroPreview" label="Gambar hero" hint="Bila diisi, gambar tampil di sisi kanan hero pada layar lebar. JPG, PNG, WEBP, AVIF. Maksimal 2 MB." />
            </div>
        </section>

        <section class="panel" id="about" aria-labelledby="h-about">
            <div class="panel__head"><div><h2 id="h-about">Tentang, visi, misi</h2><p>Isi bagian Tentang pada website.</p></div></div>
            <div class="panel__body form-grid">
                <div class="field">
                    <label for="s-business_field">Bidang usaha</label>
                    <input id="s-business_field" type="text" name="business_field" class="input" value="{{ $v('business_field') }}" placeholder="contoh: Jasa pengembangan perangkat lunak dan konsultasi IT">
                </div>
                <div class="field">
                    <label for="s-about_paragraph_1">Paragraf 1: sejarah dan latar belakang</label>
                    <textarea id="s-about_paragraph_1" name="about_paragraph_1" rows="3" class="input">{{ $v('about_paragraph_1') }}</textarea>
                </div>
                <div class="field">
                    <label for="s-about_paragraph_2">Paragraf 2: gambaran umum</label>
                    <textarea id="s-about_paragraph_2" name="about_paragraph_2" rows="3" class="input">{{ $v('about_paragraph_2') }}</textarea>
                </div>
                <div class="field">
                    <label for="s-vision_text">Visi</label>
                    <textarea id="s-vision_text" name="vision_text" rows="2" class="input">{{ $v('vision_text') }}</textarea>
                </div>
                <div class="field">
                    <label for="s-mission_text">Misi</label>
                    <textarea id="s-mission_text" name="mission_text" rows="3" class="input" placeholder="1. Misi pertama 2. Misi kedua 3. Misi ketiga">{{ $v('mission_text') }}</textarea>
                    <p class="hint">Awali tiap poin dengan nomor (1. 2. 3.) agar tampil sebagai daftar bernomor.</p>
                </div>
            </div>
        </section>

        <section class="panel" id="stats" aria-labelledby="h-stats">
            <div class="panel__head"><div><h2 id="h-stats">Pencapaian</h2><p>Angka di awal teks akan dianimasikan menghitung naik. Kosongkan untuk menyembunyikan.</p></div></div>
            <div class="panel__body">
                <div class="cols-4">
                    <div class="field"><label for="s-stat_projects">Proyek selesai</label><input id="s-stat_projects" type="text" name="stat_projects" class="input" value="{{ $v('stat_projects') }}" placeholder="85+"></div>
                    <div class="field"><label for="s-stat_clients">Klien aktif</label><input id="s-stat_clients" type="text" name="stat_clients" class="input" value="{{ $v('stat_clients') }}" placeholder="40+"></div>
                    <div class="field"><label for="s-stat_years">Tahun pengalaman</label><input id="s-stat_years" type="text" name="stat_years" class="input" value="{{ $v('stat_years') }}" placeholder="6"></div>
                    <div class="field"><label for="s-stat_satisfaction">Kepuasan klien</label><input id="s-stat_satisfaction" type="text" name="stat_satisfaction" class="input" value="{{ $v('stat_satisfaction') }}" placeholder="99%"></div>
                </div>
            </div>
        </section>

        <section class="panel" id="contact" aria-labelledby="h-contact">
            <div class="panel__head"><div><h2 id="h-contact">Kontak</h2><p>Tampil di bagian Kontak dan footer.</p></div></div>
            <div class="panel__body form-grid">
                <div class="field">
                    <label for="s-contact_address">Alamat kantor</label>
                    <textarea id="s-contact_address" name="contact_address" rows="2" class="input">{{ $v('contact_address') }}</textarea>
                    <p class="hint">Baris terakhir alamat (misalnya kota) juga tampil di bagian bawah hero.</p>
                </div>
                <div class="cols-2">
                    <div class="field"><label for="s-contact_email">Email</label><input id="s-contact_email" type="email" name="contact_email" class="input" value="{{ $v('contact_email') }}"></div>
                    <div class="field"><label for="s-contact_phone">Telepon</label><input id="s-contact_phone" type="text" name="contact_phone" class="input" value="{{ $v('contact_phone') }}" inputmode="tel"></div>
                </div>
                <div class="field">
                    <label for="s-contact_website">Website</label>
                    <input id="s-contact_website" type="url" name="contact_website" class="input" value="{{ $v('contact_website') }}" placeholder="https://mainepicglobal.com">
                    <p class="hint">Bila diisi, kode QR menuju website ini dibuat otomatis di bagian Kontak.</p>
                </div>
            </div>
        </section>

        <section class="panel" id="social" aria-labelledby="h-social">
            <div class="panel__head"><div><h2 id="h-social">Media sosial</h2><p>Isi URL lengkap. Kolom kosong tidak ditampilkan di footer.</p></div></div>
            <div class="panel__body">
                <div class="cols-2">
                    <div class="field"><label for="s-social_linkedin">LinkedIn</label><input id="s-social_linkedin" type="text" name="social_linkedin" class="input" value="{{ $v('social_linkedin') }}" placeholder="https://linkedin.com/company/..."></div>
                    <div class="field"><label for="s-social_instagram">Instagram</label><input id="s-social_instagram" type="text" name="social_instagram" class="input" value="{{ $v('social_instagram') }}" placeholder="https://instagram.com/..."></div>
                    <div class="field"><label for="s-social_facebook">Facebook</label><input id="s-social_facebook" type="text" name="social_facebook" class="input" value="{{ $v('social_facebook') }}" placeholder="https://facebook.com/..."></div>
                    <div class="field"><label for="s-social_twitter">X (Twitter)</label><input id="s-social_twitter" type="text" name="social_twitter" class="input" value="{{ $v('social_twitter') }}" placeholder="https://x.com/..."></div>
                </div>
            </div>
        </section>

        <div class="form-foot savebar">
            <button type="submit" class="btn btn--primary"><i data-lucide="check" aria-hidden="true"></i><span class="btn__label">Simpan semua perubahan</span></button>
            <span class="form-foot__hint">Ctrl + S untuk menyimpan</span>
        </div>
    </div>
</form>
@endsection
