<div class="mb-3">
    <label class="form-label">Judul Proyek</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $portfolio->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <input type="text" name="category" class="form-control" value="{{ old('category', $portfolio->category ?? '') }}" placeholder="contoh: Web Application, Mobile Application">
</div>

<div class="mb-3">
    <label class="form-label">Nama Klien (opsional)</label>
    <input type="text" name="client_name" class="form-control" value="{{ old('client_name', $portfolio->client_name ?? '') }}" placeholder="contoh: PT Sumber Makmur">
</div>

<div class="mb-3">
    <label class="form-label">Upload Gambar (opsional, maks 2MB)</label>
    <input type="file" name="image_file" class="form-control" accept="image/*">
    @isset($portfolio)
        @if ($portfolio->image_url)
            <img src="{{ $portfolio->image_url }}" class="mt-2 rounded" style="max-height:120px;">
        @endif
    @endisset
</div>

<div class="mb-3">
    <label class="form-label">Atau URL Gambar (jika tidak upload file)</label>
    <input type="text" name="image" class="form-control" value="{{ old('image', $portfolio->image ?? '') }}" placeholder="https://...">
</div>

<div class="mb-3">
    <label class="form-label">Tags/Teknologi (pisahkan dengan koma)</label>
    <input type="text" name="tags" class="form-control" value="{{ old('tags', isset($portfolio) ? implode(', ', $portfolio->tags ?? []) : '') }}" placeholder="React, Node.js, PostgreSQL">
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi (opsional)</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description', $portfolio->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Link Proyek (opsional)</label>
    <input type="url" name="project_url" class="form-control" value="{{ old('project_url', $portfolio->project_url ?? '') }}" placeholder="https://...">
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Urutan Tampil</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', $portfolio->order ?? 0) }}" min="0">
    </div>
    <div class="col-md-6 mb-3 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $portfolio->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Tampilkan di website</label>
        </div>
    </div>
</div>
