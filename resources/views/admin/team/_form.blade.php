<div class="cols-2">
    <div class="field">
        <label for="f-name">Nama</label>
        <input id="f-name" type="text" name="name" class="input" value="{{ old('name', $member->name ?? '') }}" required maxlength="255" autocomplete="off">
    </div>
    <div class="field">
        <label for="f-role">Jabatan</label>
        <input id="f-role" type="text" name="role" class="input" value="{{ old('role', $member->role ?? '') }}" required maxlength="255" placeholder="contoh: Chief Executive Officer">
    </div>
</div>

<x-admin.image file="photo_file" url="photo" :url-value="$member->photo ?? ''" :current="$member->photo_url ?? null" label="Foto" variant="round" hint="Foto potret, idealnya rasio 4:5. Maksimal 2 MB." />

<div class="field">
    <label for="f-description">Deskripsi singkat <span class="opt">(opsional)</span> <span class="count" id="c-description"></span></label>
    <textarea id="f-description" name="description" rows="3" class="input" data-count="c-description" placeholder="Pengalaman dan keahlian utama dalam satu atau dua kalimat.">{{ old('description', $member->description ?? '') }}</textarea>
</div>

<div class="cols-2">
    <x-admin.order :value="$member->order ?? 0" />
    <x-admin.toggle :checked="$member->is_active ?? true" />
</div>
