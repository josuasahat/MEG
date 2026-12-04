<div class="field">
    <label for="f-title">Judul nilai</label>
    <input id="f-title" type="text" name="title" class="input" value="{{ old('title', $companyValue->title ?? '') }}" required maxlength="255" placeholder="contoh: Inovasi tanpa henti">
</div>

<div class="field">
    <label for="f-description">Deskripsi <span class="count" id="c-description"></span></label>
    <textarea id="f-description" name="description" rows="3" class="input" required data-count="c-description">{{ old('description', $companyValue->description ?? '') }}</textarea>
</div>

<x-admin.icon name="icon" :value="$companyValue->icon ?? 'zap'" />

@php $color = old('color', $companyValue->color ?? 'gold'); @endphp
<div class="field">
    <span class="label">Warna benang</span>
    <div class="segment" role="radiogroup" aria-label="Warna benang">
        <label><input type="radio" name="color" value="gold" @checked($color === 'gold')><span><span class="swatch" style="background:#d89319"></span> Emas</span></label>
        <label><input type="radio" name="color" value="navy" @checked($color === 'navy')><span><span class="swatch" style="background:#203e7a"></span> Navy</span></label>
        <label><input type="radio" name="color" value="teal" @checked($color === 'teal')><span><span class="swatch" style="background:#59b0ba"></span> Teal</span></label>
    </div>
    <p class="hint">Warna garis dan ikon nilai ini di website.</p>
</div>

<div class="cols-2">
    <x-admin.order :value="$companyValue->order ?? 0" />
    <x-admin.toggle :checked="$companyValue->is_active ?? true" />
</div>
