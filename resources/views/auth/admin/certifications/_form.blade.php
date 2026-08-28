<div class="mb-3">
    <label class="form-label">Nama Sertifikat/Penghargaan</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $certification->name ?? '') }}" placeholder="contoh: ISO 27001, Google Cloud Partner, Juara 1 Startup Award" required>
</div>

<div class="mb-3">
    <label class="form-label">Jenis</label>
    <select name="type" class="form-select">
        <option value="certification" {{ old('type', $certification->type ?? '') == 'certification' ? 'selected' : '' }}>Sertifikat</option>
        <option value="award" {{ old('type', $certification->type ?? '') == 'award' ? 'selected' : '' }}>Penghargaan</option>
    </select>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Penerbit/Penyelenggara (opsional)</label>
        <input type="text" name="issuer" class="form-control" value="{{ old('issuer', $certification->issuer ?? '') }}" placeholder="contoh: BSI Group">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tahun (opsional)</label>
        <input type="text" name="year" class="form-control" value="{{ old('year', $certification->year ?? '') }}" placeholder="2023">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Upload Logo/Badge (opsional, maks 2MB)</label>
    <input type="file" name="image_file" class="form-control" accept="image/*">
    @isset($certification)
        @if ($certification->image_url)
            <img src="{{ $certification->image_url }}" class="mt-2 rounded border p-2" style="max-height:80px;background:#fff;">
        @endif
    @endisset
</div>

<div class="mb-3">
    <label class="form-label">Atau URL Logo/Badge (jika tidak upload file)</label>
    <input type="text" name="image" class="form-control" value="{{ old('image', $certification->image ?? '') }}" placeholder="https://...">
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Urutan Tampil</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', $certification->order ?? 0) }}" min="0">
    </div>
    <div class="col-md-6 mb-3 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $certification->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Tampilkan di website</label>
        </div>
    </div>
</div>
