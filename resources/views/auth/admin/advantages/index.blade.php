@extends('layouts.admin')

@section('title', 'Keunggulan Perusahaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0">Daftar Keunggulan Perusahaan</h6>
    <a href="{{ route('admin.advantages.create') }}" class="btn btn-brand btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Keunggulan
    </a>
</div>

<div class="bg-white rounded-3 p-4 shadow-sm">
    <p class="text-secondary small mb-3">Poin-poin ini tampil di section "Mengapa Memilih Kami?" pada landing page.</p>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Urutan</th>
                    <th>Poin Keunggulan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($advantages as $advantage)
                    <tr>
                        <td>{{ $advantage->order }}</td>
                        <td>{{ $advantage->text }}</td>
                        <td>
                            @if ($advantage->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.advantages.edit', $advantage) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('admin.advantages.destroy', $advantage) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus poin keunggulan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary">Belum ada poin keunggulan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $advantages->links() }}</div>
</div>
@endsection
