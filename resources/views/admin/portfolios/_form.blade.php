<div class="field">
    <label for="f-title">Judul proyek</label>
    <input id="f-title" type="text" name="title" class="input" value="{{ old('title', $portfolio->title ?? '') }}" required maxlength="255" placeholder="contoh: FinDash, dashboard keuangan">
</div>

<div class="cols-2">
    <div class="field">
        <label for="f-category">Kategori</label>
        <input id="f-category" type="text" name="category" class="input" value="{{ old('category', $portfolio->category ?? '') }}" maxlength="100" placeholder="contoh: Web Application" list="category-list">
        <p class="hint">Dipakai sebagai filter di website. Gunakan nama yang sama untuk proyek sejenis.</p>
        <datalist id="category-list">
            <option value="Web Application"><option value="Mobile Application"><option value="Enterprise System"><option value="UI/UX Design">
        </datalist>
    </div>
    <div class="field">
        <label for="f-client">Nama klien <span class="opt">(opsional)</span></label>
        <input id="f-client" type="text" name="client_name" class="input" value="{{ old('client_name', $portfolio->client_name ?? '') }}" maxlength="255" placeholder="contoh: PT Sumber Makmur">
    </div>
</div>

<x-admin.image file="image_file" url="image" :url-value="$portfolio->image ?? ''" :current="$portfolio->image_url ?? null" label="Gambar proyek" />

<div class="field">
    <label for="f-tags">Teknologi <span class="opt">(pisahkan dengan koma)</span></label>
    <input id="f-tags" type="text" name="tags" class="input" data-chips="comma" value="{{ old('tags', isset($portfolio) ? implode(', ', $portfolio->tags ?? []) : '') }}" placeholder="React, Node.js, PostgreSQL">
    <div class="chips" aria-hidden="true"></div>
</div>

<div class="field">
    <label for="f-description">Cerita proyek <span class="opt">(opsional)</span> <span class="count" id="c-description"></span></label>
    <textarea id="f-description" name="description" rows="4" class="input" data-count="c-description" placeholder="Masalah klien, solusi yang dibangun, dan hasilnya.">{{ old('description', $portfolio->description ?? '') }}</textarea>
    <p class="hint">Tampil di jendela detail saat pengunjung memilih proyek ini.</p>
</div>

<div class="field">
    <label for="f-url">Link proyek <span class="opt">(opsional)</span></label>
    <input id="f-url" type="url" name="project_url" class="input" value="{{ old('project_url', $portfolio->project_url ?? '') }}" placeholder="https://...">
</div>

<div class="cols-2">
    <x-admin.order :value="$portfolio->order ?? 0" />
    <x-admin.toggle :checked="$portfolio->is_active ?? true" />
</div>
