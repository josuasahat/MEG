<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $member->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Jabatan</label>
    <input type="text" name="role" class="form-control" value="{{ old('role', $member->role ?? '') }}" placeholder="contoh: Chief Executive Officer" required>
</div>

<div class="mb-3">
    <label class="form-label">Upload Foto (opsional, maks 2MB)</label>
    <input type="file" name="photo_file" class="form-control" accept="image/*">
    @isset($member)
        @if ($member->photo_url)
            <img src="{{ $member->photo_url }}" class="mt-2 rounded-circle" style="width:80px;height:80px;object-fit:cover;">
        @endif
    @endisset
</div>

<div class="mb-3">
    <label class="form-label">Atau URL Foto (jika tidak upload file)</label>
    <input type="text" name="photo" class="form-control" value="{{ old('photo', $member->photo ?? '') }}" placeholder="https://...">
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi Singkat</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description', $member->description ?? '') }}</textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Urutan Tampil</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', $member->order ?? 0) }}" min="0">
    </div>
    <div class="col-md-6 mb-3 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $member->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Tampilkan di website</label>
        </div>
    </div>
</div>
