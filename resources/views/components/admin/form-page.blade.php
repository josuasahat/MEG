@props(['action', 'method' => 'POST', 'back', 'submit' => 'Simpan', 'files' => false])
<form method="POST" action="{{ $action }}" @if ($files) enctype="multipart/form-data" @endif data-track class="panel panel--narrow">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif
    <div class="panel__body form-grid">
        {{ $slot }}
    </div>
    <div class="form-foot">
        <button type="submit" class="btn btn--primary"><i data-lucide="check" aria-hidden="true"></i><span class="btn__label">{{ $submit }}</span></button>
        <a href="{{ $back }}" class="btn btn--ghost">Batal</a>
        <span class="form-foot__hint">Ctrl + S untuk menyimpan</span>
    </div>
</form>
