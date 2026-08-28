<div class="mb-3">
    <label class="form-label">Nama Perusahaan/Mitra</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $partner->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Upload Logo (opsional, maks 2MB, disarankan background transparan/putih)</label>
    <input type="file" name="logo_file" class="form-control" accept="image/*">
    @isset($partner)
        @if ($partner->logo_url)
            <img src="{{ $partner->logo_url }}" class="mt-2 rounded border p-2" style="max-height:80px;background:#fff;">
        @endif
    @endisset
</div>

<div class="mb-3">
    <label class="form-label">Atau URL Logo (jika tidak upload file)</label>
    <input type="text" name="logo" class="form-control" value="{{ old('logo', $partner->logo ?? '') }}" placeholder="https://...">
</div>

<div class="mb-3">
    <label class="form-label">Website Mitra (opsional)</label>
    <input type="url" name="website_url" class="form-control" value="{{ old('website_url', $partner->website_url ?? '') }}" placeholder="https://...">
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Urutan Tampil</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', $partner->order ?? 0) }}" min="0">
    </div>
    <div class="col-md-6 mb-3 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $partner->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Tampilkan di website</label>
        </div>
    </div>
</div>
