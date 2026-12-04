<div class="field">
    <label for="f-name">Nama perusahaan</label>
    <input id="f-name" type="text" name="name" class="input" value="{{ old('name', $partner->name ?? '') }}" required maxlength="255">
    <p class="hint">Ditampilkan bila logo tidak tersedia, dan dipakai sebagai teks alternatif logo.</p>
</div>

<x-admin.image file="logo_file" url="logo" :url-value="$partner->logo ?? ''" :current="$partner->logo_url ?? null" label="Logo" variant="contain" hint="Latar transparan atau putih paling rapi. Maksimal 2 MB." />

<div class="field">
    <label for="f-web">Website partner <span class="opt">(opsional)</span></label>
    <input id="f-web" type="url" name="website_url" class="input" value="{{ old('website_url', $partner->website_url ?? '') }}" placeholder="https://...">
</div>

<div class="cols-2">
    <x-admin.order :value="$partner->order ?? 0" />
    <x-admin.toggle :checked="$partner->is_active ?? true" />
</div>
