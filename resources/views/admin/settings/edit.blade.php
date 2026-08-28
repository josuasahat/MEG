@extends('layouts.admin')

@section('title', 'Pengaturan Konten')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-3 p-4 shadow-sm mb-3">
        <h6 class="mb-3">Umum</h6>
        <div class="mb-3">
            <label class="form-label">Nama Perusahaan</label>
            <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $settings['company_name'] ?? '') }}">
            <div class="form-text">Gunakan format "Nama Depan Belakang" — kata pertama otomatis tampil putih, sisanya cyan di navbar.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Tagline Perusahaan (opsional)</label>
            <input type="text" name="company_tagline" class="form-control" value="{{ old('company_tagline', $settings['company_tagline'] ?? '') }}" placeholder="contoh: Mitra Transformasi Digital Anda">
            <div class="form-text">Tampil sebagai kalimat pendek di bawah logo pada bagian Cover/Hero.</div>
        </div>
    </div>

    <div class="bg-white rounded-3 p-4 shadow-sm mb-3">
        <h6 class="mb-3">Hero / Cover</h6>

        <div class="mb-3">
            <label class="form-label">Foto/Ilustrasi Hero — URL Gambar (opsional)</label>
            <input type="text" name="hero_image" class="form-control" value="{{ old('hero_image', $settings['hero_image'] ?? '') }}" placeholder="https://...">
            <div class="form-text">Isi salah satu: URL gambar, atau upload file di bawah ini.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Atau Upload Gambar (opsional)</label>
            <input type="file" name="hero_image_file" class="form-control" accept="image/*">
            <div class="form-text">Format: JPG, PNG, WEBP,AVIF. Max 2MB. Kalau upload file, ini akan lebih diprioritaskan daripada URL di atas.</div>
        </div>

        @if (!empty($settings['hero_image']))
            <div class="mb-3">
                <label class="form-label d-block">Preview saat ini</label>
                <img src="{{ Str::startsWith($settings['hero_image'], ['http://', 'https://']) ? $settings['hero_image'] : asset('storage/' . $settings['hero_image']) }}"
                     alt="Hero saat ini" class="rounded" style="max-height: 150px;">
            </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Badge Kecil di Atas Judul</label>
            <input type="text" name="hero_badge" class="form-control" value="{{ old('hero_badge', $settings['hero_badge'] ?? '') }}">
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Judul Baris 1</label>
                <input type="text" name="hero_title_line1" class="form-control" value="{{ old('hero_title_line1', $settings['hero_title_line1'] ?? '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Judul Baris 2 (warna gradient)</label>
                <input type="text" name="hero_title_line2" class="form-control" value="{{ old('hero_title_line2', $settings['hero_title_line2'] ?? '') }}">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Subjudul / Deskripsi Hero</label>
            <textarea name="hero_subtitle" rows="2" class="form-control">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
        </div>
    </div>

    <div class="bg-white rounded-3 p-4 shadow-sm mb-3">
        <h6 class="mb-3">Tentang, Visi & Misi</h6>
        <div class="mb-3">
            <label class="form-label">Bidang Usaha</label>
            <input type="text" name="business_field" class="form-control" value="{{ old('business_field', $settings['business_field'] ?? '') }}" placeholder="contoh: Jasa Pengembangan Perangkat Lunak & Konsultasi IT">
        </div>
        <div class="mb-3">
            <label class="form-label">Paragraf Tentang 1 (Sejarah & Latar Belakang)</label>
            <textarea name="about_paragraph_1" rows="3" class="form-control">{{ old('about_paragraph_1', $settings['about_paragraph_1'] ?? '') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Paragraf Tentang 2 (Gambaran Umum)</label>
            <textarea name="about_paragraph_2" rows="3" class="form-control">{{ old('about_paragraph_2', $settings['about_paragraph_2'] ?? '') }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Visi</label>
                <textarea name="vision_text" rows="2" class="form-control">{{ old('vision_text', $settings['vision_text'] ?? '') }}</textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Misi</label>
                <textarea name="mission_text" rows="2" class="form-control">{{ old('mission_text', $settings['mission_text'] ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3 p-4 shadow-sm mb-3">
        <h6 class="mb-3">Statistik / Pencapaian</h6>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Proyek Selesai</label>
                <input type="text" name="stat_projects" class="form-control" value="{{ old('stat_projects', $settings['stat_projects'] ?? '') }}" placeholder="85+">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Klien Aktif</label>
                <input type="text" name="stat_clients" class="form-control" value="{{ old('stat_clients', $settings['stat_clients'] ?? '') }}" placeholder="40+">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Tahun Pengalaman</label>
                <input type="text" name="stat_years" class="form-control" value="{{ old('stat_years', $settings['stat_years'] ?? '') }}" placeholder="6 Thn">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Kepuasan Klien</label>
                <input type="text" name="stat_satisfaction" class="form-control" value="{{ old('stat_satisfaction', $settings['stat_satisfaction'] ?? '') }}" placeholder="99%">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3 p-4 shadow-sm mb-3">
        <h6 class="mb-3">Kontak</h6>
        <div class="mb-3">
            <label class="form-label">Alamat Kantor</label>
            <textarea name="contact_address" rows="2" class="form-control">{{ old('contact_address', $settings['contact_address'] ?? '') }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Website</label>
            <input type="url" name="contact_website" class="form-control" value="{{ old('contact_website', $settings['contact_website'] ?? '') }}" placeholder="https://mainepicglobal.com">
            <div class="form-text">Kalau diisi, QR Code otomatis dibuat di section Kontak yang mengarah ke website ini.</div>
        </div>
    </div>

    <div class="bg-white rounded-3 p-4 shadow-sm mb-3">
        <h6 class="mb-3">Media Sosial (link URL lengkap)</h6>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Facebook</label>
                <input type="text" name="social_facebook" class="form-control" value="{{ old('social_facebook', $settings['social_facebook'] ?? '') }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Twitter / X</label>
                <input type="text" name="social_twitter" class="form-control" value="{{ old('social_twitter', $settings['social_twitter'] ?? '') }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">LinkedIn</label>
                <input type="text" name="social_linkedin" class="form-control" value="{{ old('social_linkedin', $settings['social_linkedin'] ?? '') }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Instagram</label>
                <input type="text" name="social_instagram" class="form-control" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}">
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-brand">Simpan Semua Perubahan</button>
</form>
@endsection