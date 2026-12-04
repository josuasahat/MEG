@props([
    'file',                 // nama input file, contoh: image_file
    'url',                  // nama input URL, contoh: image
    'urlValue' => '',
    'current' => null,      // URL gambar saat ini untuk pratinjau
    'label' => 'Gambar',
    'variant' => 'cover',   // cover | contain | round
    'hint' => 'JPG, PNG, WEBP. Maksimal 2 MB.',
])
@php $pid = 'pv-' . $file; @endphp
<div class="field">
    <span class="label">{{ $label }} <span class="opt">(opsional)</span></span>
    <div class="drop {{ $variant === 'contain' ? 'drop--contain' : '' }} {{ $variant === 'round' ? 'drop--round' : '' }}">
        <div class="drop__preview" id="{{ $pid }}">
            @if ($current)
                <img src="{{ $current }}" alt="Gambar saat ini">
            @else
                <i data-lucide="image-plus" aria-hidden="true"></i>
            @endif
        </div>
        <div class="drop__text">
            <strong>{{ $current ? 'Ganti gambar' : 'Unggah gambar' }}</strong>
            <span>Seret file ke sini atau klik untuk memilih. {{ $hint }}</span>
            <div class="drop__file" hidden></div>
        </div>
        <input type="file" name="{{ $file }}" accept="image/*" aria-label="{{ $label }}: pilih file">
    </div>
    <div class="or">atau pakai URL gambar</div>
    <input type="text" name="{{ $url }}" class="input" value="{{ old($url, $urlValue) }}" placeholder="https://..." data-preview-target="{{ $pid }}" aria-label="{{ $label }}: URL gambar">
    <p class="hint">File yang diunggah diprioritaskan daripada URL.</p>
</div>
