<div class="field">
    <label for="f-name">Nama sertifikat atau penghargaan</label>
    <input id="f-name" type="text" name="name" class="input" value="{{ old('name', $certification->name ?? '') }}" required maxlength="255" placeholder="contoh: ISO 27001, Google Cloud Partner">
</div>

@php $type = old('type', $certification->type ?? 'certification'); @endphp
<div class="field">
    <span class="label">Jenis</span>
    <div class="segment" role="radiogroup" aria-label="Jenis">
        <label><input type="radio" name="type" value="certification" @checked($type === 'certification')><span><i data-lucide="shield-check" aria-hidden="true"></i> Sertifikat</span></label>
        <label><input type="radio" name="type" value="award" @checked($type === 'award')><span><i data-lucide="trophy" aria-hidden="true"></i> Penghargaan</span></label>
    </div>
</div>

<div class="cols-2">
    <div class="field">
        <label for="f-issuer">Penerbit atau penyelenggara <span class="opt">(opsional)</span></label>
        <input id="f-issuer" type="text" name="issuer" class="input" value="{{ old('issuer', $certification->issuer ?? '') }}" placeholder="contoh: BSI Group">
    </div>
    <div class="field">
        <label for="f-year">Tahun <span class="opt">(opsional)</span></label>
        <input id="f-year" type="text" name="year" class="input" value="{{ old('year', $certification->year ?? '') }}" placeholder="{{ date('Y') }}" inputmode="numeric" maxlength="10" style="max-width:160px">
    </div>
</div>

<x-admin.image file="image_file" url="image" :url-value="$certification->image ?? ''" :current="$certification->image_url ?? null" label="Logo atau foto sertifikat" variant="contain" />

<div class="cols-2">
    <x-admin.order :value="$certification->order ?? 0" />
    <x-admin.toggle :checked="$certification->is_active ?? true" />
</div>
