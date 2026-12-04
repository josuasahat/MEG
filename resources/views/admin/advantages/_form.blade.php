<div class="field">
    <label for="f-text">Poin keunggulan <span class="count" id="c-text"></span></label>
    <input id="f-text" type="text" name="text" class="input" value="{{ old('text', $advantage->text ?? '') }}" required maxlength="255" data-count="c-text" placeholder="contoh: Tim ahli (Senior Developer, UI/UX, DevOps).">
    <p class="hint">Satu kalimat pendek dan spesifik bekerja paling baik.</p>
</div>

<div class="cols-2">
    <x-admin.order :value="$advantage->order ?? 0" />
    <x-admin.toggle :checked="$advantage->is_active ?? true" />
</div>
