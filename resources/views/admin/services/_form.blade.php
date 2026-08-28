<div class="mb-3">
    <label class="form-label">Judul Layanan</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $service->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">
        Nama Icon (lucide.dev)
        <a href="https://lucide.dev/icons/" target="_blank" class="small">lihat daftar icon &rarr;</a>
    </label>
    <input type="text" name="icon" class="form-control" value="{{ old('icon', $service->icon ?? 'monitor') }}" placeholder="contoh: monitor, smartphone, layers, database">
    <div class="form-text">Tulis nama icon persis seperti di lucide.dev, format kebab-case (contoh: check-circle-2).</div>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="3" class="form-control" required>{{ old('description', $service->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Poin Benefit (satu baris = satu poin)</label>
    <textarea name="benefits" rows="3" class="form-control" placeholder="Performa Tinggi&#10;SEO Friendly">{{ old('benefits', isset($service) ? implode("\n", $service->benefits ?? []) : '') }}</textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Urutan Tampil</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', $service->order ?? 0) }}" min="0">
    </div>
    <div class="col-md-6 mb-3 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Tampilkan di website</label>
        </div>
    </div>
</div>
