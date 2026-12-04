@props(['active' => false])
@if ($active)
    <span class="badge badge--on">Tampil</span>
@else
    <span class="badge badge--off">Disembunyikan</span>
@endif
