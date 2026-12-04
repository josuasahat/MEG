@props(['name' => 'icon', 'value' => '', 'picks' => ['monitor', 'smartphone', 'layers', 'database', 'cloud', 'shield-check', 'search', 'code', 'cpu', 'zap', 'users', 'trophy', 'rocket', 'heart-handshake', 'lightbulb', 'gem']])
<div class="field">
    <label for="f-{{ $name }}">Icon <span class="opt">(nama dari lucide.dev)</span></label>
    <div class="icon-input">
        <span class="icon-input__preview" aria-hidden="true"></span>
        <input id="f-{{ $name }}" type="text" name="{{ $name }}" class="input" value="{{ old($name, $value) }}" placeholder="contoh: monitor" autocomplete="off" spellcheck="false">
    </div>
    <p class="hint" style="color:var(--red)" data-icon-status aria-live="polite"></p>
    <div class="icon-picks" role="group" aria-label="Pilih icon cepat">
        @foreach ($picks as $p)
            <button type="button" class="icon-pick" data-icon="{{ $p }}" aria-pressed="false" title="{{ $p }}" aria-label="Pakai icon {{ $p }}"><i data-lucide="{{ $p }}" aria-hidden="true"></i></button>
        @endforeach
    </div>
    <p class="hint">Pilih salah satu di atas atau ketik nama lain dari <a href="https://lucide.dev/icons/" target="_blank" rel="noopener">katalog lucide.dev</a>, format kebab-case.</p>
</div>
