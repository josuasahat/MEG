@props(['name' => 'is_active', 'checked' => true, 'label' => 'Tampilkan di website', 'hint' => 'Matikan untuk menyembunyikan tanpa menghapus.'])
<label class="switch">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked))>
    <span class="switch__track" aria-hidden="true"></span>
    <span class="switch__text">{{ $label }}@if ($hint)<small>{{ $hint }}</small>@endif</span>
</label>
