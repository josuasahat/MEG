@props(['action', 'what' => 'data ini'])
<form action="{{ $action }}" method="POST" data-confirm="{{ ucfirst($what) }} akan dihapus permanen dan tidak bisa dikembalikan.">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn--sm btn--icon btn--danger" aria-label="Hapus {{ $what }}" title="Hapus"><i data-lucide="trash-2" aria-hidden="true"></i></button>
</form>
