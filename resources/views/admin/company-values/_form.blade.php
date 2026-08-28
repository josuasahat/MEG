<div class="mb-3">
    <label class="form-label">Judul Nilai</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $companyValue->title ?? '') }}" placeholder="contoh: Inovasi Tanpa Henti" required>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="3" class="form-control" required>{{ old('description', $companyValue->description ?? '') }}</textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">
            Nama Icon (lucide.dev)
            <a href="https://lucide.dev/icons/" target="_blank" class="small">lihat daftar icon &rarr;</a>
        </label>
        <input type="text" name="icon" class="form-control" value="{{ old('icon', $companyValue->icon ?? 'zap') }}" placeholder="contoh: zap, shield-check, users, trophy">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Warna Aksen</label>
        <select name="color" class="form-select">
            <option value="gold" {{ old('color', $companyValue->color ?? 'gold') == 'gold' ? 'selected' : '' }}>Gold (#d89319)</option>
            <option value="navy" {{ old('color', $companyValue->color ?? '') == 'navy' ? 'selected' : '' }}>Navy (#203e7a)</option>
            <option value="teal" {{ old('color', $companyValue->color ?? '') == 'teal' ? 'selected' : '' }}>Teal (#59b0ba)</option>
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Urutan Tampil</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', $companyValue->order ?? 0) }}" min="0">
    </div>
    <div class="col-md-6 mb-3 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $companyValue->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Tampilkan di website</label>
        </div>
    </div>
</div>
