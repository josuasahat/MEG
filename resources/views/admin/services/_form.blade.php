<div class="field">
    <label for="f-title">Judul layanan</label>
    <input id="f-title" type="text" name="title" class="input" value="{{ old('title', $service->title ?? '') }}" required maxlength="255" placeholder="contoh: Custom Web Development">
</div>

<x-admin.icon name="icon" :value="$service->icon ?? 'monitor'" />

<div class="field">
    <label for="f-description">Deskripsi <span class="count" id="c-description"></span></label>
    <textarea id="f-description" name="description" rows="3" class="input" required data-count="c-description">{{ old('description', $service->description ?? '') }}</textarea>
    <p class="hint">Satu atau dua kalimat tentang apa yang klien dapatkan.</p>
</div>

<div class="field">
    <label for="f-benefits">Poin benefit <span class="opt">(satu baris satu poin)</span></label>
    <textarea id="f-benefits" name="benefits" rows="4" class="input" data-chips="lines" placeholder="Performa tinggi&#10;SEO friendly">{{ old('benefits', isset($service) ? implode("\n", $service->benefits ?? []) : '') }}</textarea>
    <div class="chips" aria-hidden="true"></div>
</div>

<div class="cols-2">
    <x-admin.order :value="$service->order ?? 0" />
    <x-admin.toggle :checked="$service->is_active ?? true" />
</div>
