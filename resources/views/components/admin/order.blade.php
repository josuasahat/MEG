@props(['value' => 0])
<div class="field">
    <label for="f-order">Urutan tampil</label>
    <input id="f-order" type="number" name="order" class="input" value="{{ old('order', $value) }}" min="0" style="max-width:160px">
    <p class="hint">Angka kecil tampil lebih dulu.</p>
</div>
